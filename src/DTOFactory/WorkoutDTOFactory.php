<?php

namespace App\DTOFactory;

use App\Entity\WorkoutClass;
use App\DTO\WorkoutDTO;

class WorkoutDTOFactory
{
    public function create(
        WorkoutClass $workout
    ): WorkoutDTO
    {
        $availableSpots = 
            $workout->getCapacity() - count($workout->getBookings());
        
        $workoutDTO = new WorkoutDTO(
            id: $workout->getId(),
            title: $workout->getTitle(),
            description: $workout->getDescription(),
            duration: $workout->getDuration(),
            capacity: $workout->getCapacity(),
            scheduledAt: $workout->getScheduledAt()->format('d-m-Y H:i'),
            trainer: $workout->getTrainer()->getFullName(),
            avalableSpots: $availableSpots
        );

        return $workoutDTO;
    }
}