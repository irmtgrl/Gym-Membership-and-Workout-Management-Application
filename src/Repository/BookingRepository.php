<?php

namespace App\Repository;

use App\Entity\Booking;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Entity\WorkoutClass;

/**
 * @extends ServiceEntityRepository<Booking>
 */
class BookingRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Booking::class);
    }

    public function countBookingsForWorkout(
        WorkoutClass $workout
    ): int
    {
        return (int) $this->createQueryBuilder('b')
            ->select('COUNT(b.id)')
            ->where('b.workout = :workout')
            ->setParameter('workout', $workout)
            ->orderBy('COUNT(b.id)', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findFullyBookedClasses(
        WorkoutClass $workout
    ): array
    {
        return $this->createQueryBuilder('w')
            ->join('w.bookings', 'b')
            ->groupBy('w.id')
            ->having('COUNT(b.id) >= w.capacity')
            ->getQuery()
            ->getResult();
    }

    public function findBookingsOfTrainee(
        Trainee $trainee
    ): array
    {
        return $this->createQueryBuiler('b')
            ->join('b.workoutClasses', 'w')
            ->addSelect('w')
            ->where('b.trainee = :trainee')
            ->setParameter('trainee', $trainee)
            ->orderBy('w.scheduledAt', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
