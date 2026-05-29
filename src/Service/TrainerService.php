<?php

namespace App\Service;

use App\Entity\Trainer;

class TrainerService
{
    public function __construct(
        private Trainer $trainer,
        private WorkoutClassRepository $workoutRepository
    ) {}

    public function getTrainerSchedule(): array
    {
        $schedule = $this->workoutRepository->findWorkoutByTrainer($trainer);

        return $schedule;
    }

}