<?php

namespace OrmClassMetadata;

use Doctrine\ORM\EntityManager;
use Doctrine\ORM\EntityManagerInterface;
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
	public function classMetadataGenerics(ClassMetadata $metadata): void
	{
		assertType('class-string<OrmClassMetadata\MyEntity>', $metadata->getName());
		assertType('ReflectionClass<covariant OrmClassMetadata\MyEntity>', $metadata->getReflectionClass());
		assertType('class-string', $metadata->getAssociationTargetClass('foo'));
		assertType('class-string<Doctrine\ORM\EntityRepository>|null', $metadata->customRepositoryClassName);
	}

	public function getClassMetadata(EntityManagerInterface $entityManagerInterface, EntityManager $entityManager, string $className): void
	{
		assertType('Doctrine\ORM\Mapping\ClassMetadata<OrmClassMetadata\MyEntity>', $entityManagerInterface->getClassMetadata(MyEntity::class));
		assertType('Doctrine\ORM\Mapping\ClassMetadata<OrmClassMetadata\MyEntity>', $entityManager->getClassMetadata(MyEntity::class));
		assertType('Doctrine\ORM\Mapping\ClassMetadata<object>', $entityManagerInterface->getClassMetadata($className));
	}

}
