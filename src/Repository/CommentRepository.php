<?php

namespace App\Repository;

use App\Entity\Comment;
use App\Entity\Course;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Comment>
 */
class CommentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Comment::class);
    }

    
    /**
     * Récupère uniquement les commentaires actifs d'une formation.
     *
     * @return Comment[]
     */
    public function findByCourseOrdered(Course $course): array
    {
        return $this->createQueryBuilder('c')
            ->andWhere('c.course = :course')
            ->andWhere('c.isDisabled = :disabled')
            ->setParameter('course', $course)
            ->setParameter('disabled', false)
            ->orderBy('c.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

}