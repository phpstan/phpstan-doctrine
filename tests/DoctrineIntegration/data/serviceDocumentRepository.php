<?php

namespace ServiceDocumentRepositoryStub;

use Doctrine\Bundle\MongoDBBundle\Repository\ServiceDocumentRepository;
use function PHPStan\Testing\assertType;

class MyDocument
{

}

/**
 * @extends ServiceDocumentRepository<MyDocument>
 */
class MyRepository extends ServiceDocumentRepository
{

	public function doFoo(): void
	{
		assertType('ServiceDocumentRepositoryStub\MyDocument|null', $this->find(1));
		assertType('Doctrine\ODM\MongoDB\Mapping\ClassMetadata<ServiceDocumentRepositoryStub\MyDocument>', $this->getClassMetadata());
		assertType('class-string<ServiceDocumentRepositoryStub\MyDocument>', $this->getClassName());
	}

}
