<?php

namespace ConnectionNewStatic;

use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Driver;

class MyConnection extends Connection
{

	public static function create(Driver $driver): self
	{
		return new static([], $driver);
	}

}
