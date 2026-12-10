<?php declare(strict_types = 1);

namespace PHPStan\Stubs\Doctrine;

use Composer\InstalledVersions;
use OutOfBoundsException;
use PHPStan\PhpDoc\StubFilesExtension;
use function class_exists;
use function dirname;
use function strpos;
use function version_compare;

class StubFilesExtensionLoader implements StubFilesExtension
{

	public function getFiles(): array
	{
		$stubsDir = dirname(dirname(dirname(__DIR__))) . '/stubs';
		$files = [];

		if ($this->isInstalledVersion('doctrine/dbal', 4)) {
			$files[] = $stubsDir . '/DBAL/Connection4.stub';
			$files[] = $stubsDir . '/DBAL/ArrayParameterType.stub';
			$files[] = $stubsDir . '/DBAL/ParameterType.stub';
		} else {
			$files[] = $stubsDir . '/DBAL/Connection.stub';
		}

		$ormVersion = $this->getInstalledVersion('doctrine/orm');
		if ($ormVersion === null || version_compare($ormVersion, '3.0.0', '<')) {
			// doctrine/orm 3 declares the generics and type aliases of ClassMetadata itself
			// and no longer has ClassMetadataInfo
			$files[] = $stubsDir . '/ORM/Mapping/ClassMetadata.stub';
			$files[] = $stubsDir . '/ORM/Mapping/ClassMetadataInfo.stub';
			$files[] = $stubsDir . '/ORM/Id/AbstractIdGenerator.stub';
		}

		if ($ormVersion !== null && version_compare($ormVersion, '3.7.0', '>=')) {
			// Paginator is deprecated since doctrine/orm 3.7
			$files[] = $stubsDir . '/ORM/Tools/Pagination/PaginatorOrm37.stub';
		} else {
			$files[] = $stubsDir . '/ORM/Tools/Pagination/Paginator.stub';
		}

		if ($ormVersion !== null && version_compare($ormVersion, '2.20.0', '>=')) {
			$files[] = $stubsDir . '/EntityManagerInterface.stub';
		} else {
			// getClassMetadata() has a conditional return type since doctrine/orm 2.20
			$files[] = $stubsDir . '/EntityManagerInterfaceBeforeOrm220.stub';
		}

		// doctrine/doctrine-bundle declares the generics of all its repository classes since 2.8.2,
		// and on doctrine/orm 3 its ServiceEntityRepository no longer extends LazyServiceEntityRepository
		$doctrineBundleVersion = $this->getInstalledVersion('doctrine/doctrine-bundle');
		if ($doctrineBundleVersion !== null) {
			if (version_compare($doctrineBundleVersion, '2.8.1', '<')) {
				$files[] = $stubsDir . '/ServiceEntityRepository.stub';
			} elseif (version_compare($doctrineBundleVersion, '2.8.2', '<')) {
				$files[] = $stubsDir . '/LazyServiceEntityRepository.stub';
			}
		}

		// doctrine/mongodb-odm-bundle declares the same generics since 4.4.0
		$mongoDbBundleVersion = $this->getInstalledVersion('doctrine/mongodb-odm-bundle');
		if ($mongoDbBundleVersion !== null && version_compare($mongoDbBundleVersion, '4.4.0', '<')) {
			$files[] = $stubsDir . '/ServiceDocumentRepository.stub';
		}

		// doctrine/persistence declares the method types of the ClassMetadata stub since 3.4.4 and 4.1.2,
		// and since 4.2.0 also @method tags that its replacing class PHPDoc would drop
		$persistenceVersion = $this->getInstalledVersion('doctrine/persistence');
		if ($persistenceVersion !== null && version_compare($persistenceVersion, '4.2.0', '>=')) {
			$files[] = $stubsDir . '/Persistence/Mapping/ClassMetadataPersistence42.stub';
		} else {
			$files[] = $stubsDir . '/Persistence/Mapping/ClassMetadata.stub';
		}

		$collectionsVersion = $this->getInstalledVersion('doctrine/collections');
		if ($collectionsVersion !== null && strpos($collectionsVersion, '1.') === 0) {
			$files[] = $stubsDir . '/Collections/ReadableCollection1.stub';
			$files[] = $stubsDir . '/Collections/Collection1.stub';
			$files[] = $stubsDir . '/Collections/Selectable1.stub';
		} else {
			if ($collectionsVersion !== null && version_compare($collectionsVersion, '3.0.0', '>=')) {
				// ReadableCollection extends Selectable since doctrine/collections 3
				$files[] = $stubsDir . '/Collections/ReadableCollection3.stub';
			} else {
				$files[] = $stubsDir . '/Collections/ReadableCollection.stub';
			}
			$files[] = $stubsDir . '/Collections/Collection.stub';
			$files[] = $stubsDir . '/Collections/Selectable.stub';
		}

		return $files;
	}

	private function isInstalledVersion(string $package, int $majorVersion): bool
	{
		$installedVersion = $this->getInstalledVersion($package);

		return $installedVersion !== null && strpos($installedVersion, $majorVersion . '.') === 0;
	}

	private function getInstalledVersion(string $package): ?string
	{
		if (!class_exists(InstalledVersions::class)) {
			return null;
		}

		try {
			return InstalledVersions::getVersion($package);
		} catch (OutOfBoundsException $e) {
			return null;
		}
	}

}
