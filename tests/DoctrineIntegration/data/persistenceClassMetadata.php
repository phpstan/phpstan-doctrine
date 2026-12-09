<?php

namespace PersistenceClassMetadataStub;

use Doctrine\Persistence\Mapping\ClassMetadata;
use function PHPStan\Testing\assertType;

class Foo
{

}

/**
 * @param ClassMetadata<Foo> $metadata
 */
function classMetadata(ClassMetadata $metadata): void
{
	assertType('class-string<PersistenceClassMetadataStub\Foo>', $metadata->getName());
	assertType('list<string>', $metadata->getIdentifier());
	assertType('ReflectionClass<covariant PersistenceClassMetadataStub\Foo>', $metadata->getReflectionClass());
}
