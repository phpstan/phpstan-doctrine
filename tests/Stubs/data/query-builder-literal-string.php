<?php

namespace QueryBuilderLiteralString;

use Doctrine\ORM\QueryBuilder;
use function PHPStan\Testing\assertType;

function aliases(QueryBuilder $queryBuilder): void
{
	assertType('list<literal-string>', $queryBuilder->getRootAliases());
	assertType('list<literal-string>', $queryBuilder->getAllAliases());
}
