<?php

namespace App\Service;

use App\Entity\Trainee;
use App\Repository\BookingRepository;

class MembershipService
{
    public function __construct(

    ) {}
    
    public function validateMembership(
        Trainee $trainee,
        BookingRepository $bookingRepository
    ): void
    {
        if($trainee->getMembershipPlan()->getName() === 'Basic') {
            $activeBookings = count($this->bookingRepository->findBookingsOfTrainee($trainee));

            if($activeBookings >= 4)
                throw new \Exception('Basic membership limit reached.');
        }
    }
}