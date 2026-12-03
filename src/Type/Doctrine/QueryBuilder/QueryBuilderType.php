<?php declare(strict_types = 1);

namespace PHPStan\Type\Doctrine\QueryBuilder;

use PhpParser\Node\Expr\MethodCall;
use PHPStan\Type\ObjectType;
use PHPStan\Type\Type;
use function spl_object_hash;

/** @api */
abstract class QueryBuilderType extends ObjectType
{

	/** @var array<string, MethodCall> */
	private array $methodCalls = [];

	final public function __construct(
		string $className,
		?Type $subtractedType = null
	)
	{
		parent::__construct($className, $subtractedType);
	}

	/**
	 * @return array<string, MethodCall>
	 */
	public function getMethodCalls(): array
	{
		return $this->methodCalls;
	}

	public function append(MethodCall $methodCall): self
	{
		$object = new static($this->getClassName());
		$object->methodCalls = $this->methodCalls;
		// Keyed by the call node so that applying the same call to the same builder
		// state (such as when a loop body is analysed again) yields an equal type.
		// The type keeps the node alive, so its key cannot be reused by another node.
		$object->methodCalls[spl_object_hash($methodCall)] = $methodCall;

		return $object;
	}

}
