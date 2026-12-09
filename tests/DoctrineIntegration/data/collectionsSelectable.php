<?php

namespace CollectionsSelectable;

use Doctrine\Common\Collections\Selectable;
use function PHPStan\Testing\assertType;

class Foo
{

}

/**
 * @param Selectable<array-key, mixed> $selectable
 * @return ($selectable is Selectable<int, object> ? true : false)
 */
function isSelectableOfObjects(Selectable $selectable): bool
{
	return true;
}

/**
 * @param Selectable<int, Foo> $selectable
 */
function selectableIsCovariant(Selectable $selectable): void
{
	assertType('true', isSelectableOfObjects($selectable));
}
