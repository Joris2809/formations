<?php

namespace App\Repository;

use App\Entity\News;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

class NewsRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, News::class);
    }

    public function findAllOrdered(): array
    {
        return $this->createQueryBuilder('n')
            ->orderBy('n.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findPublished(): array
    {
        return $this->createQueryBuilder('n')
            ->andWhere('n.isPublished = :published')
            ->setParameter('published', true)
            ->orderBy('n.publishedAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function createOrderedQueryBuilder(bool $onlyPublished = false): QueryBuilder
    {
        $qb = $this->createQueryBuilder('n');

        if ($onlyPublished) {
            $qb->andWhere('n.isPublished = :published')
                ->setParameter('published', true)
                ->orderBy('n.publishedAt', 'DESC');
        } else {
            $qb->orderBy('n.createdAt', 'DESC');
        }

        return $qb;
    }
}