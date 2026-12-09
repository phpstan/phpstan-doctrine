<?php declare(strict_types = 1);

namespace PHPStan\DoctrineIntegration;

use Composer\InstalledVersions;
use Composer\Semver\VersionParser;
use Doctrine\Common\Collections\AbstractLazyCollection;
use Doctrine\Common\Collections\Selectable;
use PHPStan\Testing\TypeInferenceTestCase;
use function is_a;

class TypeInferenceTest extends TypeInferenceTestCase
{

	public function dataFileAsserts(): iterable
	{
		yield from $this->gatherAssertTypes(__DIR__ . '/data/getRepository.php');
		yield from $this->gatherAssertTypes(__DIR__ . '/data/isEmpty.php');
		yield from $this->gatherAssertTypes(__DIR__ . '/data/Collection.php');

		if (is_a(AbstractLazyCollection::class, Selectable::class, true)) { // @phpstan-ignore function.alreadyNarrowedType
			yield from $this->gatherAssertTypes(__DIR__ . '/data/repositoryMatching-collection26.php');
		} else {
			yield from $this->gatherAssertTypes(__DIR__ . '/data/repositoryMatching-collection25.php');
		}

		if (InstalledVersions::satisfies(new VersionParser(), 'doctrine/collections', '>=2.0')) {
			yield from $this->gatherAssertTypes(__DIR__ . '/data/collectionsSelectable.php');
		}
		if (InstalledVersions::satisfies(new VersionParser(), 'doctrine/collections', '>=3.0')) {
			yield from $this->gatherAssertTypes(__DIR__ . '/data/readableCollectionMatching-collections3.php');
		}

		yield from $this->gatherAssertTypes(__DIR__ . '/data/persistenceClassMetadata.php');
		if (InstalledVersions::satisfies(new VersionParser(), 'doctrine/persistence', '>=4.2')) {
			yield from $this->gatherAssertTypes(__DIR__ . '/data/persistenceClassMetadata-persistence42.php');
		}

		yield from $this->gatherAssertTypes(__DIR__ . '/data/dbalConnection.php');
		if (InstalledVersions::satisfies(new VersionParser(), 'doctrine/dbal', '>=4.0')) {
			yield from $this->gatherAssertTypes(__DIR__ . '/data/dbalConnection-dbal4.php');
		}

		yield from $this->gatherAssertTypes(__DIR__ . '/data/ormClassMetadata.php');
		yield from $this->gatherAssertTypes(__DIR__ . '/data/entityManagerStubs.php');
		yield from $this->gatherAssertTypes(__DIR__ . '/data/paginator.php');
		yield from $this->gatherAssertTypes(__DIR__ . '/data/repositoryStubs.php');
		if (!InstalledVersions::satisfies(new VersionParser(), 'doctrine/orm', '>=3.0')) {
			yield from $this->gatherAssertTypes(__DIR__ . '/data/ormClassMetadata-orm2.php');
			yield from $this->gatherAssertTypes(__DIR__ . '/data/entityManagerStubs-orm2.php');
			yield from $this->gatherAssertTypes(__DIR__ . '/data/repositoryStubs-orm2.php');
		} else {
			yield from $this->gatherAssertTypes(__DIR__ . '/data/entityManagerStubs-orm3.php');
			yield from $this->gatherAssertTypes(__DIR__ . '/data/repositoryStubs-orm3.php');
		}

		if (InstalledVersions::isInstalled('doctrine/mongodb-odm')) {
			yield from $this->gatherAssertTypes(__DIR__ . '/data/odmStubs.php');
		}

		if (InstalledVersions::isInstalled('doctrine/doctrine-bundle')) {
			yield from $this->gatherAssertTypes(__DIR__ . '/data/serviceEntityRepository.php');
		}

		if (InstalledVersions::isInstalled('doctrine/mongodb-odm-bundle')) {
			yield from $this->gatherAssertTypes(__DIR__ . '/data/serviceDocumentRepository.php');
		}

		if (!InstalledVersions::satisfies(new VersionParser(), 'doctrine/orm', '>=3.8')) {
			return;
		}

		yield from $this->gatherAssertTypes(__DIR__ . '/data/classMetadataIndexMapping.php');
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

	public static function getAdditionalConfigFiles(): array
	{
		return [__DIR__ . '/../../extension.neon'];
	}

}
