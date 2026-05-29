<?php

namespace App\Service;

use App\Entity\Trainee;
use App\Entity\WorkoutClass;
use App\Entity\Booking;
use App\Repository\BookingRepository;

class BookingService
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private BookingRepository $bookingRepository
    ) {}

    public function bookWorkout(
        Trainee $trainee,
        WorkoutClass $workout
    ): void
    {
        $existingBooking = $this->bookingRepository->findOneBy([
            'trainee' => $trainee,
            'workout' => $workout
        ]);

        if($existingBooking)
            throw new \Exception('User already booked this class!');

        $currentBookings = count($workout->getBookings());

        if($currentBookings >= $workout->getCapacity())
            throw new \Exception('This class is fully booked! Try booking another day.');

        $booking = new Booking();
        $booking->setTrainee($trainee);
        $booking->setWorkoutClass($workout);
        $booking->setBookedAt(new \DateTime());
        
        $this->entityManager->persist($booking);
        $this->entityManager->flush();
    }

    public function cancelBooking(
        Booking $booking
    ): void 
    {
        $this->entityManager->remove($booking);
        $this->entityManager->flush();
    }
}