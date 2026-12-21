<?php declare(strict_types = 1);

namespace PHPStan\Type\Doctrine\QueryBuilder;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\QueryBuilder;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\CallLike;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\StaticCall;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name;
use PHPStan\Analyser\Scope;
use PHPStan\Reflection\ClassReflection;
use PHPStan\Reflection\MethodReflection;
use PHPStan\Reflection\ParametersAcceptorSelector;
use PHPStan\Type\ExpressionTypeResolverExtension;
use PHPStan\Type\NeverType;
use PHPStan\Type\ObjectType;
use PHPStan\Type\Type;
use PHPStan\Type\TypeCombinator;
use function count;

class ReturnQueryBuilderExpressionTypeResolverExtension implements ExpressionTypeResolverExtension
{

	private const METHOD_COVERED_ELSEWHERE = 1;
	private const METHOD_CANNOT_RETURN_QUERY_BUILDER = 2;
	private const METHOD_CAN_RETURN_QUERY_BUILDER = 3;

	private OtherMethodQueryBuilderParser $otherMethodQueryBuilderParser;

	private ObjectType $queryBuilderObjectType;

	/** @var array<string, self::METHOD_*> */
	private array $methodKinds = [];

	public function __construct(
		OtherMethodQueryBuilderParser $otherMethodQueryBuilderParser
	)
	{
		$this->otherMethodQueryBuilderParser = $otherMethodQueryBuilderParser;
		$this->queryBuilderObjectType = new ObjectType(QueryBuilder::class);
	}

	public function getType(Expr $expr, Scope $scope): ?Type
	{
		if (!$expr instanceof MethodCall && !$expr instanceof StaticCall) {
			return null;
		}

		if ($expr->isPartialFunctionApplication()) {
			return null;
		}

		$methodReflection = $this->getMethodReflection($expr, $scope);

		if ($methodReflection === null) {
			return null;
		}

		$returnType = ParametersAcceptorSelector::selectFromArgs($scope, $expr->getArgs(), $methodReflection->getVariants())->getReturnType();

		$returnsQueryBuilder = $this->queryBuilderObjectType->isSuperTypeOf($returnType)->yes();

		if (!$returnsQueryBuilder) {
			return null;
		}

		$queryBuilderTypes = $this->otherMethodQueryBuilderParser->findQueryBuilderTypesInCalledMethod($scope, $methodReflection);
		if (count($queryBuilderTypes) === 0) {
			return null;
		}

		return TypeCombinator::union(...$queryBuilderTypes);
	}

	/**
	 * @param StaticCall|MethodCall $call
	 */
	private function getMethodReflection(CallLike $call, Scope $scope): ?MethodReflection
	{
		if (!$call->name instanceof Identifier) {
			return null;
		}

		if ($call instanceof MethodCall) {
			$callerType = $scope->getType($call->var);
		} else {
			if (!$call->class instanceof Name) {
				return null;
			}
			$callerType = $scope->resolveTypeByName($call->class);
		}

		$methodName = $call->name->name;

		$callerClassReflections = $callerType->getObjectClassReflections();
		$canReturnQueryBuilder = count($callerClassReflections) === 0;
		$scopeCacheKey = $scope->isInClass() ? $scope->getClassReflection()->getCacheKey() : '';
		foreach ($callerClassReflections as $callerClassReflection) {
			// the scope decides which method is called when the class has more with the same name
			$cacheKey = $callerClassReflection->getCacheKey() . '::' . $methodName . '::' . $scopeCacheKey;
			$methodKind = $this->methodKinds[$cacheKey] ??= $this->getMethodKind($callerClassReflection, $methodName, $scope);
			if ($methodKind === self::METHOD_COVERED_ELSEWHERE) {
				return null;
			}
			if ($methodKind !== self::METHOD_CAN_RETURN_QUERY_BUILDER) {
				continue;
			}

			$canReturnQueryBuilder = true;
		}

		if (!$canReturnQueryBuilder) {
			return null;
		}

		return $scope->getMethodReflection($callerType, $methodName);
	}

	/**
	 * This extension is asked about every method call of the analysed code, and almost none
	 * of them returns a QueryBuilder. What the declared return type of a method rules out
	 * is the same for each call of it, so it is found once instead of resolving the method
	 * and the types of the arguments of each call.
	 *
	 * @return self::METHOD_*
	 */
	private function getMethodKind(ClassReflection $callerClassReflection, string $methodName, Scope $scope): int
	{
		if ($callerClassReflection->is(QueryBuilder::class)) {
			return self::METHOD_COVERED_ELSEWHERE; // covered by QueryBuilderMethodDynamicReturnTypeExtension
		}
		if ($methodName === 'createQueryBuilder' && $callerClassReflection->is(EntityRepository::class)) {
			return self::METHOD_COVERED_ELSEWHERE; // covered by EntityRepositoryCreateQueryBuilderDynamicReturnTypeExtension
		}
		if ($methodName === 'createQueryBuilder' && $callerClassReflection->is(EntityManagerInterface::class)) {
			return self::METHOD_COVERED_ELSEWHERE; // no need to dive there
		}

		if (!$callerClassReflection->hasMethod($methodName)) {
			return self::METHOD_CAN_RETURN_QUERY_BUILDER; // the type of the caller decides
		}

		// template types and conditional return types are resolved for each call, which only narrows them
		foreach ($callerClassReflection->getMethod($methodName, $scope)->getVariants() as $variant) {
			// never when no value of the declared return type is a QueryBuilder
			if (!TypeCombinator::intersect($this->queryBuilderObjectType, $variant->getReturnType()) instanceof NeverType) {
				return self::METHOD_CAN_RETURN_QUERY_BUILDER;
			}
		}

		return self::METHOD_CANNOT_RETURN_QUERY_BUILDER;
	}

}
