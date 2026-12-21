<?php declare(strict_types = 1);  // lint >= 8.1

namespace QueryResult\CreateQuery;

use Doctrine\Common\Collections\Criteria;
use Doctrine\ORM\AbstractQuery;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\Query\Expr\Andx;
use Doctrine\ORM\Query\Expr\From;
use Doctrine\ORM\QueryBuilder;
use QueryResult\Entities\Many;
use function PHPStan\Testing\assertType;

class QueryBuilderExpressionTypeResolverTest
{

	/**
	 * @var MyRepository
	 */
	private $myRepository;

	public function testQueryTypeIsInferredOnAcrossMethods(EntityManagerInterface $em): void
	{
		$query = $this->getQueryBuilder($em)->getQuery();
		$branchingQuery = $this->getBranchingQueryBuilder($em)->getQuery();

		assertType('Doctrine\ORM\Query<null, QueryResult\Entities\Many>', $query);
		assertType('Doctrine\ORM\Query<null, QueryResult\Entities\Many>#1|Doctrine\ORM\Query<null, QueryResult\Entities\Many>#2', $branchingQuery);
	}

	public function testQueryTypeIsInferredOnAcrossMethodsEvenWhenVariableAssignmentIsUsed(EntityManagerInterface $em): void
	{
		$queryBuilder = $this->getQueryBuilder($em);

		assertType('Doctrine\ORM\Query<null, QueryResult\Entities\Many>', $queryBuilder->getQuery());
	}

	public function testQueryBuilderPassedElsewhereNotTracked(EntityManagerInterface $em): void
	{
		$queryBuilder = $this->getQueryBuilder($em);
		$queryBuilder->indexBy('m', 'm.stringColumn');

		$this->adjustQueryBuilderToIndexByInt($queryBuilder);

		assertType('Doctrine\ORM\Query<string, QueryResult\Entities\Many>', $queryBuilder->getQuery());
	}

	public function testDiveIntoCustomEntityRepository(EntityManagerInterface $em): void
	{
		$queryBuilder = $this->myRepository->getCustomQueryBuilder($em);

		assertType('Doctrine\ORM\Query<null, QueryResult\Entities\Many>', $queryBuilder->getQuery());
	}


	public function testStaticCallWorksToo(EntityManagerInterface $em): void
	{
		$queryBuilder = self::getStaticQueryBuilder($em);

		assertType('Doctrine\ORM\Query<null, QueryResult\Entities\Many>', $queryBuilder->getQuery());
	}

	public function testFirstClassCallableDoesNotFail(EntityManagerInterface $em): void
	{
		$this->getQueryBuilder(...);
	}

	public function testNullableQueryBuilderIsNotInferred(EntityManagerInterface $em): void
	{
		assertType('Doctrine\\ORM\\QueryBuilder|null', $this->getNullableQueryBuilder($em));
	}

	public function testQueryBuilderReturnedAsTemplateIsInferred(EntityManagerInterface $em): void
	{
		assertType('Doctrine\ORM\Query<null, QueryResult\Entities\Many>', $this->getObjectOfClass($em, QueryBuilder::class)->getQuery());
	}

	public function testQueryBuilderReturnedConditionallyIsInferred(EntityManagerInterface $em): void
	{
		assertType('Doctrine\ORM\Query<null, QueryResult\Entities\Many>', $this->getQueryBuilderIf($em, true)->getQuery());
		assertType('null', $this->getQueryBuilderIf($em, false));
	}

	public function testMethodNotReturningQueryBuilderIsNotInferred(EntityManagerInterface $em): void
	{
		assertType('int', $this->getManyCount($em));
	}

	private function adjustQueryBuilderToIndexByInt(QueryBuilder $qb): void
	{
		$qb->indexBy('m', 'm.intColumn');
	}

	private function getQueryBuilderRecursively(EntityManagerInterface $em): QueryBuilder
	{
		return $this->getQueryBuilderRecursively($em);
	}

	private function getQueryBuilderRecursivelyInLoop(EntityManagerInterface $em): QueryBuilder
	{
		return $this->getQueryBuilderRecursivelyInLoop2($em);
	}

	private function getQueryBuilderRecursivelyInLoop2(EntityManagerInterface $em): QueryBuilder
	{
		return $this->getQueryBuilderRecursivelyInLoop($em);
	}

	private function getQueryBuilder(EntityManagerInterface $em): QueryBuilder
	{
		return $em->createQueryBuilder()
			->select('m')
			->from(Many::class, 'm');
	}

	private static function getStaticQueryBuilder(EntityManagerInterface $em): QueryBuilder
	{
		return $em->createQueryBuilder()
			->select('m')
			->from(Many::class, 'm');
	}

	/**
	 * @template T of object
	 * @param class-string<T> $class
	 * @return T
	 */
	private function getObjectOfClass(EntityManagerInterface $em, string $class): object
	{
		return $em->createQueryBuilder()
			->select('m')
			->from(Many::class, 'm');
	}

	/**
	 * @return ($build is true ? QueryBuilder : null)
	 */
	private function getQueryBuilderIf(EntityManagerInterface $em, bool $build): ?QueryBuilder
	{
		if (!$build) {
			return null;
		}

		return $em->createQueryBuilder()
			->select('m')
			->from(Many::class, 'm');
	}

	private function getManyCount(EntityManagerInterface $em): int
	{
		return count($em->createQueryBuilder()
			->select('m')
			->from(Many::class, 'm')
			->getQuery()
			->getResult());
	}

	private function getNullableQueryBuilder(EntityManagerInterface $em): ?QueryBuilder
	{
		return $em->createQueryBuilder()
			->select('m')
			->from(Many::class, 'm');
	}

	private function getBranchingQueryBuilder(EntityManagerInterface $em): QueryBuilder
	{
		$queryBuilder = $em->createQueryBuilder()
			->select('m')
			->from(Many::class, 'm');

		if (random_int(0, 1) === 1) {
			$queryBuilder->andWhere('m.intColumn = 1');
		}

		return $queryBuilder;
	}
}

class MyRepository extends EntityRepository {

	private function getCustomQueryBuilder(EntityManagerInterface $em): QueryBuilder
	{
		return $em->createQueryBuilder()
			->select('m')
			->from(Many::class, 'm');
	}
}
