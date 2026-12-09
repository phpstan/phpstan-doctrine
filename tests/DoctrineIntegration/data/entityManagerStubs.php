<?php

namespace EntityManagerStubs;

use Doctrine\ORM\Decorator\EntityManagerDecorator;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ObjectManager;
use function PHPStan\Testing\assertType;

class MyEntity
{

}

class Foo
{

	public function wrapInTransaction(EntityManager $entityManager, EntityManagerInterface $entityManagerInterface, EntityManagerDecorator $decorator): void
	{
		assertType('1', $entityManager->wrapInTransaction(static function (EntityManager $em): int {
			return 1;
		}));
		assertType('1', $decorator->wrapInTransaction(static function (EntityManagerInterface $em): int {
			return 1;
		}));
		assertType('1', $entityManagerInterface->wrapInTransaction(static function (EntityManagerInterface $em): int {
			return 1;
		}));
	}

	public function membersDeclaredByTheOriginals(EntityManager $entityManager, EntityManagerInterface $entityManagerInterface, EntityManagerDecorator $decorator, ObjectManager $objectManager): void
	{
		assertType('EntityManagerStubs\MyEntity|null', $entityManager->getReference(MyEntity::class, 1));
		assertType('EntityManagerStubs\MyEntity|null', $entityManagerInterface->getReference(MyEntity::class, 1));
		assertType('EntityManagerStubs\MyEntity|null', $decorator->getReference(MyEntity::class, 1));
		assertType('Doctrine\ORM\EntityRepository<EntityManagerStubs\MyEntity>', $entityManager->getRepository(MyEntity::class));
		assertType('Doctrine\ORM\EntityRepository<EntityManagerStubs\MyEntity>', $decorator->getRepository(MyEntity::class));
		assertType('EntityManagerStubs\MyEntity|null', $objectManager->find(MyEntity::class, 1));
		assertType('EntityManagerStubs\MyEntity|null', $entityManager->find(MyEntity::class, 1));
		assertType('EntityManagerStubs\MyEntity|null', $decorator->find(MyEntity::class, 1));
	}

}
