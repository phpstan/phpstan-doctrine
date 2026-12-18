<?php

namespace EntityManagerStubsOrm3;

use Doctrine\ORM\EntityManagerInterface;
use function PHPStan\Testing\assertType;

class Foo
{

	public function wrapInTransaction(EntityManagerInterface $entityManager): void
	{
		assertType('1', $entityManager->wrapInTransaction(static function (EntityManagerInterface $em): int {
			return 1;
		}));
	}

}
