<?php

namespace OrmClassMetadataOrm2;

use Doctrine\ORM\Mapping\ClassMetadata;
use function PHPStan\Testing\assertType;

class MyEntity
{

}

class Foo
{

	/**
	 * @param ClassMetadata<MyEntity> $metadata
	 */
	public function classMetadataInfo(ClassMetadata $metadata): void
	{
		assertType('OrmClassMetadataOrm2\MyEntity', $metadata->newInstance());
		assertType('Doctrine\ORM\Id\AbstractIdGenerator|null', $metadata->idGenerator);
		assertType('string', $metadata->getFieldMapping('foo')['fieldName']);
	}

}
