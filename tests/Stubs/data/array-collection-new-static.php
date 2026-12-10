<?php

namespace ArrayCollectionNewStatic;

use Doctrine\Common\Collections\ArrayCollection;

/**
 * @extends ArrayCollection<int, string>
 */
class MyCollection extends ArrayCollection
{

	public static function createEmpty(): self
	{
		return new static();
	}

}
