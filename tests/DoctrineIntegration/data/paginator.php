<?php

namespace PaginatorStub;

use Doctrine\ORM\Query;
use Doctrine\ORM\Tools\Pagination\Paginator;
use function PHPStan\Testing\assertType;

class Foo
{

}

/**
 * @param Paginator<mixed> $paginator
 * @return ($paginator is Paginator<object> ? true : false)
 */
function isPaginatorOfObjects(Paginator $paginator): bool
{
	return true;
}

/**
 * @param Paginator<Foo> $paginator
 */
function paginatorIsCovariant(Paginator $paginator): void
{
	assertType('true', isPaginatorOfObjects($paginator));
}

/**
 * @param Query<mixed, Foo> $query
 */
function paginatorOfQuery(Query $query): void
{
	$paginator = new Paginator($query);
	assertType('Doctrine\ORM\Tools\Pagination\Paginator<PaginatorStub\Foo>', $paginator);
	assertType('ArrayIterator<(int|string), covariant PaginatorStub\Foo>', $paginator->getIterator());
	foreach ($paginator as $item) {
		assertType('PaginatorStub\Foo', $item);
	}
	foreach ($paginator->getIterator() as $item) {
		assertType('PaginatorStub\Foo', $item);
	}
}
