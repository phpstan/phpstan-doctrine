<?php

namespace RepositoryStubsOrm3;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Repository\RepositoryFactory;
use function PHPStan\Testing\assertType;

class MyEntity
{

}

class Foo
{

	public function repositoryFactory(RepositoryFactory $repositoryFactory, EntityManagerInterface $entityManager): void
	{
		assertType('Doctrine\ORM\EntityRepository<RepositoryStubsOrm3\MyEntity>', $repositoryFactory->getRepository($entityManager, MyEntity::class));
	}

}
