<?php

namespace PersistenceClassMetadataStubPersistence42;

use Doctrine\Persistence\Mapping\ClassMetadata;
use function PHPStan\Testing\assertType;

class Foo
{

}

/**
 * @param ClassMetadata<Foo> $metadata
 */
function fieldValue(ClassMetadata $metadata, Foo $foo): void
{
	assertType('mixed', $metadata->getFieldValue($foo, 'bar'));
	assertType('null', $metadata->setFieldValue($foo, 'bar', 1));
}
