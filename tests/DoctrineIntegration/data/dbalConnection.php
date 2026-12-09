<?php

namespace DbalConnectionStub;

use Doctrine\DBAL\Connection;
use function PHPStan\Testing\assertType;

function params(Connection $connection): void
{
	assertType('string|null', $connection->getParams()['dbname'] ?? null);
}
