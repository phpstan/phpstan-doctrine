<?php

namespace EntityManagerStubsOrm2;

use Doctrine\ORM\EntityManager;
use Doctrine\ORM\EntityManagerInterface;
use function PHPStan\Testing\assertType;

class MyEntity
{

}

class Foo
{

	public function copyAlwaysThrows(EntityManager $entityManager, MyEntity $entity): void
	{
		assertType('never', $entityManager->copy($entity));
	}

	public function copyOnInterface(EntityManagerInterface $entityManager, MyEntity $entity): void
	{
		assertType('EntityManagerStubsOrm2\MyEntity', $entityManager->copy($entity));
		assertType('EntityManagerStubsOrm2\MyEntity|null', $entityManager->getPartialReference(MyEntity::class, 1));
	}

}
