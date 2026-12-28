<?php declare(strict_types = 1);

namespace PHPStan\Type\Doctrine;

use Doctrine\Common\Annotations\AnnotationException;
use Doctrine\ODM\MongoDB\DocumentManager;
use Doctrine\ODM\MongoDB\Mapping\ClassMetadata;
use Doctrine\ODM\MongoDB\Repository\DocumentRepository;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\Mapping\MappingException;
use Doctrine\Persistence\ObjectRepository;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr\MethodCall;
use PHPStan\Analyser\Scope;
use PHPStan\Reflection\MethodReflection;
use PHPStan\Reflection\ParametersAcceptorSelector;
use PHPStan\Reflection\ReflectionProvider;
use PHPStan\Type\DynamicMethodReturnTypeExtension;
use PHPStan\Type\ErrorType;
use PHPStan\Type\Generic\GenericObjectType;
use PHPStan\Type\Generic\TemplateType;
use PHPStan\Type\MixedType;
use PHPStan\Type\ObjectType;
use PHPStan\Type\ObjectWithoutClassType;
use PHPStan\Type\Type;
use PHPStan\Type\TypeCombinator;
use function count;

class GetRepositoryDynamicReturnTypeExtension implements DynamicMethodReturnTypeExtension
{

	private ReflectionProvider $reflectionProvider;

	private ?string $repositoryClass = null;

	private ?string $ormRepositoryClass = null;

	private ?string $odmRepositoryClass = null;

	/** @var class-string */
	private string $managerClass;

	private ObjectMetadataResolver $metadataResolver;

	/**
	 * @param class-string $managerClass
	 */
	public function __construct(
		ReflectionProvider $reflectionProvider,
		?string $repositoryClass,
		?string $ormRepositoryClass,
		?string $odmRepositoryClass,
		string $managerClass,
		ObjectMetadataResolver $metadataResolver
	)
	{
		$this->reflectionProvider = $reflectionProvider;
		$this->repositoryClass = $repositoryClass;
		$this->ormRepositoryClass = $ormRepositoryClass;
		$this->odmRepositoryClass = $odmRepositoryClass;
		$this->managerClass = $managerClass;
		$this->metadataResolver = $metadataResolver;
	}

	public function getClass(): string
	{
		return $this->managerClass;
	}

	public function isMethodSupported(MethodReflection $methodReflection): bool
	{
		return $methodReflection->getName() === 'getRepository';
	}

	public function getTypeFromMethodCall(
		MethodReflection $methodReflection,
		MethodCall $methodCall,
		Scope $scope
	): Type
	{
		$calledOnType = $scope->getType($methodCall->var);
		if ((new ObjectType(DocumentManager::class))->isSuperTypeOf($calledOnType)->yes()) {
			$defaultRepositoryClass = $this->odmRepositoryClass ?? $this->repositoryClass ?? DocumentRepository::class;
		} else {
			$defaultRepositoryClass = $this->ormRepositoryClass ?? $this->repositoryClass ?? EntityRepository::class;
		}
		if (count($methodCall->getArgs()) === 0) {
			return new GenericObjectType(
				$defaultRepositoryClass,
				[new ObjectWithoutClassType()],
			);
		}
		$argType = $scope->getType($methodCall->getArgs()[0]->value);
		if (!$argType->isClassString()->yes()) {
			return $this->getDefaultReturnType($scope, $methodCall->getArgs(), $methodReflection, $defaultRepositoryClass);
		}

		$classType = $argType->getClassStringObjectType();
		$objectNames = $classType->getObjectClassNames();

		if (count($objectNames) === 0) {
			return new GenericObjectType(
				$defaultRepositoryClass,
				[$classType],
			);
		}

		$repositoryTypes = [];
		$managerName = $this->getManagerName($scope, $methodCall->getArgs());
		foreach ($objectNames as $objectName) {
			try {
				$repositoryClass = $this->getRepositoryClass($objectName, $defaultRepositoryClass, $managerName);
			} catch (\Doctrine\Persistence\Mapping\MappingException | MappingException | AnnotationException $e) {
				return $this->getDefaultReturnType($scope, $methodCall->getArgs(), $methodReflection, $defaultRepositoryClass);
			}

			$repositoryTypes[] = $this->getRepositoryType($repositoryClass, $classType);
		}

		return TypeCombinator::union(...$repositoryTypes);
	}

	/**
	 * The repository type is generic only when one of its @template tags is passed to ObjectRepository<T>.
	 * The entity takes the place of that one. Other templates are not known here, they get their default or mixed.
	 */
	private function getRepositoryType(string $repositoryClass, Type $entityType): Type
	{
		if (!$this->reflectionProvider->hasClass($repositoryClass)) {
			return new GenericObjectType($repositoryClass, [$entityType]);
		}

		$classReflection = $this->reflectionProvider->getClass($repositoryClass);
		$objectRepository = $classReflection->getAncestorWithClassName(ObjectRepository::class);
		if ($objectRepository === null) {
			return new ObjectType($repositoryClass);
		}

		$objectType = $objectRepository->getActiveTemplateTypeMap()->getType('T');
		if (
			!$objectType instanceof TemplateType
			|| $objectType->getScope()->getClassName() !== $classReflection->getName()
		) {
			return new ObjectType($repositoryClass);
		}

		$types = [];
		foreach ($classReflection->getTemplateTypeMap()->getTypes() as $name => $templateType) {
			if ($name === $objectType->getName()) {
				$types[] = $entityType;
				continue;
			}

			$default = $templateType instanceof TemplateType ? $templateType->getDefault() : null;
			$types[] = $default ?? new MixedType();
		}

		return new GenericObjectType($repositoryClass, $types);
	}

	/**
	 * @param Arg[] $args
	 */
	private function getDefaultReturnType(Scope $scope, array $args, MethodReflection $methodReflection, string $defaultRepositoryClass): Type
	{
		$defaultType = ParametersAcceptorSelector::selectFromArgs(
			$scope,
			$args,
			$methodReflection->getVariants(),
		)->getReturnType();
		$entity = $defaultType->getTemplateType(ObjectRepository::class, 'T');
		if (!$entity instanceof ErrorType) {
			return new GenericObjectType(
				$defaultRepositoryClass,
				[$entity],
			);
		}

		return $defaultType;
	}

	/**
	 * @param Arg[] $args
	 */
	private function getManagerName(Scope $scope, array $args): ?string
	{
		if (count($args) < 2) {
			return null;
		}

		$managerNames = $scope->getType($args[1]->value)->getConstantStrings();
		if (count($managerNames) !== 1) {
			return null;
		}

		return $managerNames[0]->getValue();
	}

	private function getRepositoryClass(string $className, string $defaultRepositoryClass, ?string $managerName): string
	{
		if (!$this->reflectionProvider->hasClass($className)) {
			return $defaultRepositoryClass;
		}

		$classReflection = $this->reflectionProvider->getClass($className);
		if ($classReflection->isInterface() || $classReflection->isTrait()) {
			return $defaultRepositoryClass;
		}

		if ($managerName !== null) {
			$objectManager = $this->metadataResolver->getObjectManagerByName($managerName);
			if ($objectManager !== null) {
				$metadata = $objectManager->getClassMetadata($classReflection->getName());
				$odmMetadataClass = 'Doctrine\ODM\MongoDB\Mapping\ClassMetadata';
				if ($metadata instanceof $odmMetadataClass) {
					/** @var ClassMetadata<object> $odmMetadata */
					$odmMetadata = $metadata;
					return $odmMetadata->customRepositoryClassName ?? $defaultRepositoryClass;
				}

				if ($metadata instanceof \Doctrine\ORM\Mapping\ClassMetadata) {
					return $metadata->customRepositoryClassName ?? $defaultRepositoryClass;
				}
			}
		}

		$metadata = $this->metadataResolver->getClassMetadata($classReflection->getName());
		if ($metadata !== null) {
			return $metadata->customRepositoryClassName ?? $defaultRepositoryClass;
		}

		$objectManager = $this->metadataResolver->getObjectManagerForClass($classReflection->getName());
		if ($objectManager === null) {
			return $defaultRepositoryClass;
		}

		$metadata = $objectManager->getClassMetadata($classReflection->getName());
		$odmMetadataClass = 'Doctrine\ODM\MongoDB\Mapping\ClassMetadata';
		if ($metadata instanceof $odmMetadataClass) {
			/** @var ClassMetadata<object> $odmMetadata */
			$odmMetadata = $metadata;
			return $odmMetadata->customRepositoryClassName ?? $defaultRepositoryClass;
		}

		return $defaultRepositoryClass;
	}

}
