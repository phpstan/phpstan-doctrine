<?php declare(strict_types = 1);

namespace PHPStan\Stubs;

use PHPStan\Rules\Classes\NewStaticRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<NewStaticRule>
 */
class ArrayCollectionNewStaticTest extends RuleTestCase
{

	protected function getRule(): Rule
	{
		return self::getContainer()->getByType(NewStaticRule::class); // @phpstan-ignore phpstanApi.classConstant
	}

	public function testConsistentConstructor(): void
	{
		$this->analyse([__DIR__ . '/data/array-collection-new-static.php'], []);
	}

	public static function getAdditionalConfigFiles(): array
	{
		return [
			__DIR__ . '/../../extension.neon',
		];
	}

}
