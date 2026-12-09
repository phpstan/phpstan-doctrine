<?php declare(strict_types = 1);

namespace PHPStan\Stubs;

use Composer\InstalledVersions;
use Composer\Semver\VersionParser;
use PHPStan\Analyser\OutOfClassScope;
use PHPStan\Reflection\ReflectionProvider;
use PHPStan\Testing\PHPStanTestCase;
use PHPStan\Type\VerbosityLevel;

/**
 * Tags of the original PHPDocs that the stubs used to replace.
 */
class AdditiveStubPhpDocTest extends PHPStanTestCase
{

	/**
	 * @return iterable<string, array{class-string, string, string}>
	 */
	public static function dataThrowType(): iterable
	{
		yield 'QueryBuilder::getRootAlias()' => ['Doctrine\ORM\QueryBuilder', 'getRootAlias', 'RuntimeException'];
		yield 'ObjectRepository::findBy()' => ['Doctrine\Persistence\ObjectRepository', 'findBy', 'UnexpectedValueException'];
		yield 'EntityManager::find()' => ['Doctrine\ORM\EntityManager', 'find', 'Doctrine\ORM\ORMInvalidArgumentException'];
	}

	/**
	 * @dataProvider dataThrowType
	 * @param class-string $className
	 */
	public function testThrowType(string $className, string $methodName, string $expectedThrowType): void
	{
		$method = $this->getReflectionProvider()->getClass($className)->getMethod($methodName, new OutOfClassScope());
		$throwType = $method->getThrowType();
		$this->assertNotNull($throwType);
		$this->assertStringContainsString($expectedThrowType, $throwType->describe(VerbosityLevel::typeOnly()));
	}

	public function testWhereDoesNotAcceptNamedArguments(): void
	{
		if (!InstalledVersions::satisfies(new VersionParser(), 'doctrine/orm', '>=3.0')) {
			self::markTestSkipped('QueryBuilder::where() is variadic since doctrine/orm 3.');
		}

		$method = $this->getReflectionProvider()->getClass('Doctrine\ORM\QueryBuilder')->getMethod('where', new OutOfClassScope());
		$this->assertTrue($method->acceptsNamedArguments()->no());
	}

	public function testDocumentRepositoryFindThrowType(): void
	{
		if (!InstalledVersions::isInstalled('doctrine/mongodb-odm')) {
			self::markTestSkipped('doctrine/mongodb-odm is not installed.');
		}

		$method = $this->getReflectionProvider()->getClass('Doctrine\ODM\MongoDB\Repository\DocumentRepository')->getMethod('find', new OutOfClassScope());
		$throwType = $method->getThrowType();
		$this->assertNotNull($throwType);
		$this->assertStringContainsString('Doctrine\ODM\MongoDB\LockException', $throwType->describe(VerbosityLevel::typeOnly()));
	}

	private function getReflectionProvider(): ReflectionProvider
	{
		return self::getContainer()->getByType(ReflectionProvider::class);
	}

	public static function getAdditionalConfigFiles(): array
	{
		return [
			__DIR__ . '/../../extension.neon',
		];
	}

}
