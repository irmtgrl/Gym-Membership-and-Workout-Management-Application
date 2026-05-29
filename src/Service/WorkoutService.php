<?php

namespace App\Service;

use App\Repository\WorkoutClassRepository;
use App\DTOFactory\WorkoutDTOFactory;

class WorkoutService
{
    public function __construct(
        private WorkoutClassRepository $workoutRepository,
        private WorkoutDTOFactory $dtoFactory,
    ) {}

    public function getUpcomingWorkouts(): array
    {
        $workouts = $this->workoutRepository->findUpcomingClasses();

        return array_map(
            fn($workout) => $this->dtoFactory->create($workout)
            , $workouts
        );
    }

    public function search(string $term): array 
    {
        $workouts = $this->workoutRepository->searchWorkout($term);

        return array_map(
            fn($workout) => $this->dtoFactory->create($workout)
            , $workouts
        );
    }
}