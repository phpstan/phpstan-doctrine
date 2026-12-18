<?php

namespace RepositoryStubsOrm2;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\Repository\RepositoryFactory;
use function PHPStan\Testing\assertType;

class MyEntity
{

}

/**
 * @extends EntityRepository<MyEntity>
 */
class MyRepository extends EntityRepository
{

	public function entityName(): void
	{
		assertType('class-string<RepositoryStubsOrm2\MyEntity>', $this->_entityName);
	}

}

class Foo
{

	public function repositoryFactory(RepositoryFactory $repositoryFactory, EntityManagerInterface $entityManager): void
	{
		assertType('Doctrine\Persistence\ObjectRepository<RepositoryStubsOrm2\MyEntity>', $repositoryFactory->getRepository($entityManager, MyEntity::class));
	}

}
