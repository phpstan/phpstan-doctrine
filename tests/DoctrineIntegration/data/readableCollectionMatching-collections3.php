<?php

namespace ReadableCollectionMatching3;

use Doctrine\Common\Collections\Criteria;
use Doctrine\Common\Collections\ReadableCollection;
use function PHPStan\Testing\assertType;

class Foo
{

}

/**
 * @param ReadableCollection<int, Foo> $collection
 */
function readableCollectionIsSelectable(ReadableCollection $collection): void
{
	assertType('Doctrine\Common\Collections\ReadableCollection<int, ReadableCollectionMatching3\Foo>', $collection->matching(new Criteria()));
}
