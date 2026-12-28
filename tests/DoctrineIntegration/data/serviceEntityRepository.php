<?php

namespace ServiceEntityRepositoryStub;

use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use function PHPStan\Testing\assertType;

class MyEntity
{

}

/**
 * @extends ServiceEntityRepository<MyEntity>
 */
class MyRepository extends ServiceEntityRepository
{

	public function doFoo(): void
	{
		assertType('ServiceEntityRepositoryStub\MyEntity|null', $this->find(1));
		assertType('list<ServiceEntityRepositoryStub\MyEntity>', $this->findAll());
		assertType('class-string<ServiceEntityRepositoryStub\MyEntity>', $this->getClassName());
	}

}
