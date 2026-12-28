<?php declare(strict_types = 1);

namespace PHPStan\Stubs;

use Composer\InstalledVersions;
use Composer\Semver\VersionParser;
use PHPStan\Rules\Classes\ExistingClassInClassExtendsRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<ExistingClassInClassExtendsRule>
 */
class QueryFinalTest extends RuleTestCase
{

	protected function getRule(): Rule
	{
		return self::getContainer()->getByType(ExistingClassInClassExtendsRule::class); // @phpstan-ignore phpstanApi.classConstant
	}

	public function testQueryIsFinal(): void
	{
		// Query is final by keyword before doctrine/orm 2.17 and @final since then
		$message = InstalledVersions::satisfies(new VersionParser(), 'doctrine/orm', '>=2.17')
			? 'Class QueryFinal\MyQuery extends @final class Doctrine\ORM\Query.'
			: 'Class QueryFinal\MyQuery extends final class Doctrine\ORM\Query.';

		$this->analyse([__DIR__ . '/data/query-final.php'], [
			[$message, 10],
		]);
	}

	public static function getAdditionalConfigFiles(): array
	{
		return [
			__DIR__ . '/../../extension.neon',
		];
	}

}
