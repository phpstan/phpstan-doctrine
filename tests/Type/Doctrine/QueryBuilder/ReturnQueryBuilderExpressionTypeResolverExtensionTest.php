<?php declare(strict_types = 1);

namespace PHPStan\Type\Doctrine\QueryBuilder;

use PHPStan\Testing\TypeInferenceTestCase;
use PHPUnit\Framework\Attributes\RequiresPhp;

class ReturnQueryBuilderExpressionTypeResolverExtensionTest extends TypeInferenceTestCase
{

	/** @return iterable<mixed> */
	public function dataFileAsserts(): iterable
	{
		yield from $this->gatherAssertTypes(__DIR__ . '/../data/QueryResult/queryBuilderExpressionTypeResolver.php');
	}

	/**
	 * @dataProvider dataFileAsserts
	 * @param mixed ...$args
	 */
	public function testFileAsserts(
		string $assertType,
		string $file,
		...$args
	): void
	{
		$this->assertFileAsserts($assertType, $file, ...$args);
	}

	/**
	 * @requires PHP >= 8.6.0
	 */
	#[RequiresPhp('>= 8.6.0')]
	public function testPartialFunctionApplication(): void
	{
		foreach ($this->gatherAssertTypes(__DIR__ . '/../data/QueryResult/queryBuilderExpressionTypeResolverPartialFunctionApplication.php') as $args) {
			$this->assertFileAsserts(...$args);
		}
	}

	/** @return string[] */
	public static function getAdditionalConfigFiles(): array
	{
		return [__DIR__ . '/../data/QueryResult/config.neon'];
	}

}
