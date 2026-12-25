<?php

namespace App\Repository\Portfolio;

use App\DTO\CaseFilter;
use App\Entity\Portfolio\CaseItem;
use App\Service\PaginationService;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<CaseItem>
 */
class CaseItemRepository extends ServiceEntityRepository
{
    public function __construct(
        ManagerRegistry $registry,
        private readonly PaginationService $paginationService,
    ) {
        parent::__construct($registry, CaseItem::class);
    }

    /**
     * @return CaseItem[]
     */
    public function findByFilterOnPage(CaseFilter $filter, int $page): array
    {
        $qb = $this->createFilteredQueryBuilder($filter)
            ->orderBy('c.date', 'DESC')
            ->addOrderBy('c.id', 'DESC');

        $this->paginationService->addOffsetLimitToQueryBuilderForPage($qb, $page);

        $cases = $qb->getQuery()->getResult();
        $this->loadTags($cases);

        return $cases;
    }

    public function getCountByFilter(CaseFilter $filter): int
    {
        return $this->createFilteredQueryBuilder($filter)
            ->select('count(c.id)')
            ->getQuery()
            ->getSingleScalarResult();
    }

    private function createFilteredQueryBuilder(CaseFilter $filter): QueryBuilder
    {
        $qb = $this->createQueryBuilder('c');

        if (null !== $filter->dateFrom) {
            $qb->andWhere('c.date >= :dateFrom')
                ->setParameter('dateFrom', $filter->dateFrom, Types::DATE_IMMUTABLE);
        }

        if (null !== $filter->dateTo) {
            $qb->andWhere('c.date <= :dateTo')
                ->setParameter('dateTo', $filter->dateTo, Types::DATE_IMMUTABLE);
        }

        if (!$filter->tags->isEmpty()) {
            // The subquery is used instead of a join to not duplicate cases that have several of the tags
            $matchingCases = $this->createQueryBuilder('fc')
                ->select('fc.id')
                ->join('fc.tags', 'ft')
                ->where('ft IN (:tags)');

            $qb->andWhere($qb->expr()->in('c.id', $matchingCases->getDQL()))
                ->setParameter('tags', $filter->tags);
        }

        return $qb;
    }

    /**
     * Loads the tags of all the cases by one query. They can't be joined in the main query,
     * because its limit would be applied to the joined rows instead of the cases.
     *
     * @param CaseItem[] $cases
     */
    private function loadTags(array $cases): void
    {
        if ([] === $cases) {
            return;
        }

        $this->createQueryBuilder('c')
            ->addSelect('t')
            ->leftJoin('c.tags', 't')
            ->where('c IN (:cases)')
            ->setParameter('cases', $cases)
            ->getQuery()
            ->getResult();
    }
}
