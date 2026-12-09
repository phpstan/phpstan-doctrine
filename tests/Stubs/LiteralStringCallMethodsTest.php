<?php declare(strict_types = 1);

namespace PHPStan\Stubs;

use PHPStan\Rules\Methods\CallMethodsRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<CallMethodsRule>
 */
class LiteralStringCallMethodsTest extends RuleTestCase
{

	protected function getRule(): Rule
	{
		return self::getContainer()->getByType(CallMethodsRule::class); // @phpstan-ignore phpstanApi.classConstant
	}

	public function testLiteralStringParameters(): void
	{
		$this->analyse([__DIR__ . '/data/literal-string-parameters.php'], [
			[
				'Parameter #1 $sql of method Doctrine\DBAL\Connection::executeStatement() expects literal-string, string given.',
				13,
			],
			[
				'Parameter #1 $table of method Doctrine\DBAL\Connection::insert() expects literal-string, string given.',
				14,
			],
			[
				'Parameter #1 $alias of method Doctrine\ORM\EntityRepository<object>::createQueryBuilder() expects literal-string, string given.',
				15,
			],
		]);
	}

	public static function getAdditionalConfigFiles(): array
	{
		return [
			__DIR__ . '/../../extension.neon',
			__DIR__ . '/data/literal-string.neon',
		];
	}

}
