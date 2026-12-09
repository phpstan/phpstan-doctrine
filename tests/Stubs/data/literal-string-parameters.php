<?php

namespace LiteralStringParameters;

use Doctrine\DBAL\Connection;
use Doctrine\ORM\EntityRepository;

/**
 * @param EntityRepository<object> $repository
 */
function nonLiteralStrings(Connection $connection, EntityRepository $repository, string $sql): void
{
	$connection->executeStatement($sql);
	$connection->insert($sql, []);
	$repository->createQueryBuilder($sql);
	$connection->executeStatement('DELETE FROM foo');
	$connection->insert('foo', ['bar' => 1]);
	$repository->createQueryBuilder('e');
}
