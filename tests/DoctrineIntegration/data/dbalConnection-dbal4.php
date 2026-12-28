<?php

namespace DbalConnectionStubDbal4;

use Doctrine\DBAL\Connection;
use function PHPStan\Testing\assertType;

function executeStatement(Connection $connection): void
{
	assertType('int|numeric-string', $connection->executeStatement('DELETE FROM foo'));
}
