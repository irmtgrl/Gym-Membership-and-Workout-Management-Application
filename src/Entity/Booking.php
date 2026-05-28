<?php

namespace App\Entity;

use App\Repository\BookingRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: BookingRepository::class)]
class Booking
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?\DateTime $bookedAt = null;

    #[ORM\ManyToOne(inversedBy: 'bookings')]
    #[ORM\JoinColumn(nullable: false)]
    private ?WorkoutClass $workoutClass = null;

    #[ORM\ManyToOne(inversedBy: 'bookings')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Trainee $trainee = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getBookedAt(): ?\DateTime
    {
        return $this->bookedAt;
    }

    public function setBookedAt(\DateTime $bookedAt): static
    {
        $this->bookedAt = $bookedAt;

        return $this;
    }

    public function getWorkoutClass(): ?WorkoutClass
    {
        return $this->workoutClass;
    }

    public function setWorkoutClass(?WorkoutClass $workoutClass): static
    {
        $this->workoutClass = $workoutClass;

        return $this;
    }

    public function getTrainee(): ?Trainee
    {
        return $this->trainee;
    }

    public function setTrainee(?Trainee $trainee): static
    {
        $this->trainee = $trainee;

        return $this;
    }
}
