<?php

namespace RepositoryStubs;

use Doctrine\Common\Collections\AbstractLazyCollection;
use Doctrine\Common\Collections\Selectable;
use Doctrine\ORM\EntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Persistence\ObjectManagerDecorator;
use Doctrine\Persistence\ObjectRepository;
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
		assertType('class-string<RepositoryStubs\MyEntity>', $this->getEntityName());
	}

}

class Foo
{

	/**
	 * @param EntityRepository<MyEntity> $repository
	 */
	public function entityRepository(EntityRepository $repository): void
	{
		assertType('class-string<RepositoryStubs\MyEntity>', $repository->getClassName());
		assertType('RepositoryStubs\MyEntity|null', $repository->find(1));
		assertType('RepositoryStubs\MyEntity|null', $repository->findOneBy([]));
		assertType('list<RepositoryStubs\MyEntity>', $repository->findAll());
		assertType('list<RepositoryStubs\MyEntity>', $repository->findBy([]));
	}

	/**
	 * @param ObjectRepository<MyEntity> $repository
	 */
	public function objectRepository(ObjectRepository $repository): void
	{
		assertType('class-string<RepositoryStubs\MyEntity>', $repository->getClassName());
		assertType('RepositoryStubs\MyEntity|null', $repository->find(1));
		assertType('RepositoryStubs\MyEntity|null', $repository->findOneBy([]));
		assertType('list<RepositoryStubs\MyEntity>', $repository->findAll());
		assertType('list<RepositoryStubs\MyEntity>', $repository->findBy([]));
	}

}

class Bar
{

	public function managerRegistry(ManagerRegistry $managerRegistry): void
	{
		assertType('Doctrine\ORM\EntityRepository<RepositoryStubs\MyEntity>', $managerRegistry->getRepository(MyEntity::class));
	}

	/**
	 * @param ObjectManagerDecorator<ObjectManager> $decorator
	 */
	public function objectManagerDecorator(ObjectManagerDecorator $decorator): void
	{
		assertType('RepositoryStubs\MyEntity|null', $decorator->find(MyEntity::class, 1));
		assertType('Doctrine\ORM\EntityRepository<RepositoryStubs\MyEntity>', $decorator->getRepository(MyEntity::class));
	}

	/**
	 * @param AbstractLazyCollection<int, MyEntity> $collection
	 */
	public function abstractLazyCollection(AbstractLazyCollection $collection): void
	{
		assertType('RepositoryStubs\MyEntity|false', $collection->first());
		foreach ($collection as $key => $entity) {
			assertType('int', $key);
			assertType('RepositoryStubs\MyEntity', $entity);
		}
	}

}

/**
 * @param Selectable<int, object> $selectable
 * @return ($selectable is Selectable<int, MyEntity> ? true : false)
 */
function isSelectableOfMyEntity(Selectable $selectable): bool
{
	return true;
}

/**
 * @param EntityRepository<MyEntity> $repository
 */
function entityRepositoryIsSelectable(EntityRepository $repository): void
{
	assertType('true', isSelectableOfMyEntity($repository));
}
