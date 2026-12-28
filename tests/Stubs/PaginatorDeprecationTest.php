<?php declare(strict_types = 1);

namespace PHPStan\Stubs;

use Composer\InstalledVersions;
use Composer\Semver\VersionParser;
use PHPStan\Reflection\ReflectionProvider;
use PHPStan\Testing\PHPStanTestCase;

class PaginatorDeprecationTest extends PHPStanTestCase
{

	public function testDeprecation(): void
	{
		$paginator = self::getContainer()->getByType(ReflectionProvider::class)->getClass('Doctrine\ORM\Tools\Pagination\Paginator');

		// Paginator is deprecated since doctrine/orm 3.7
		$this->assertSame(
			InstalledVersions::satisfies(new VersionParser(), 'doctrine/orm', '>=3.7'),
			$paginator->isDeprecated(),
		);
	}

	public static function getAdditionalConfigFiles(): array
	{
		return [
			__DIR__ . '/../../extension.neon',
		];
	}

}
