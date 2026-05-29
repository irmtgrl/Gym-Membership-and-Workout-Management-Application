<?php

namespace App\DTO;

class WorkoutDTO
{
    public function __construct(
        public int $id,
        public string $title,
        public string $description,
        public int $duration,
        public int $capacity,
        public ?string $scheduledAt,
        public string $trainer,
        public int $avalableSpots
    ){
    }
}