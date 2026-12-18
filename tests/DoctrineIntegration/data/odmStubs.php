<?php

namespace OdmStubs;

use Doctrine\Common\Collections\Criteria;
use Doctrine\ODM\MongoDB\DocumentManager;
use Doctrine\ODM\MongoDB\Mapping\ClassMetadata;
use Doctrine\ODM\MongoDB\Repository\DocumentRepository;
use function PHPStan\Testing\assertType;

class MyDocument
{

}

class Foo
{

	/**
	 * @param DocumentRepository<MyDocument> $repository
	 */
	public function repositoryTemplateIsResolvedInOriginalMethods(DocumentRepository $repository): void
	{
		assertType('Doctrine\ODM\MongoDB\Mapping\ClassMetadata<OdmStubs\MyDocument>', $repository->getClassMetadata());
		assertType('class-string<OdmStubs\MyDocument>', $repository->getClassName());
		assertType('OdmStubs\MyDocument|null', $repository->find(1));
		assertType('list<OdmStubs\MyDocument>', $repository->findBy([]));
		foreach ($repository->matching(new Criteria()) as $document) {
			assertType('OdmStubs\MyDocument', $document);
		}
	}

	/**
	 * @param ClassMetadata<MyDocument> $metadata
	 */
	public function classMetadataKeepsTypeAliases(ClassMetadata $metadata): void
	{
		assertType('class-string<OdmStubs\MyDocument>', $metadata->name);
		assertType('string', $metadata->getFieldMapping('foo')['fieldName']);
		foreach ($metadata->getIndexes() as $index) {
			assertType('array<string, mixed>', $index['keys']);
		}
	}

	public function documentManagerReference(DocumentManager $documentManager): void
	{
		assertType('OdmStubs\MyDocument', $documentManager->getReference(MyDocument::class, 1));
	}

}
