<?php declare(strict_types = 1);

namespace Bug841;

use Doctrine\ORM\QueryBuilder;
use function PHPStan\Testing\assertType;

class MyQueryBuilder extends QueryBuilder
{

	public function subQuery(): void
	{
		$this->getEntityManager()->createQueryBuilder()
			->select('e.id')
			->from(\stdClass::class, 'e');

		assertType('$this(Bug841\MyQueryBuilder)', $this);
	}

}
