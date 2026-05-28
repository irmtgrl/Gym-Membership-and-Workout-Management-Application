<?php

namespace App\Repository;

use App\Entity\WorkoutClass;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<WorkoutClass>
 */
class WorkoutClassRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, WorkoutClass::class);
    }

    public function findUpcomingClasses(): array
    {
        return $this->createQueryBuilder('w')
            ->join('w.trainer', 't')
            ->addSelect('t')
            ->where('w.scheduledAt > :now')
            ->setParameter('now', new \DateTime())
            ->orderBy('w.scheduledAt', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function searchWorkout(string $term): array
    {
        return $this->createQueryBuilder('w')
            ->where('LOWER w.title LIKE LOWER :term')
            ->setParameter('term', '%' . $term . '%')
            ->orderBy('w.scheduledAt', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findWorkoutByTrainer(Trainer $trainer): array
    {
        return $this->createQueryBuilder('w')
            ->where('w.trainer = :trainer')
            ->setParameter('trainer', $trainer)
            ->orderBy('w.scheduledAt', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
