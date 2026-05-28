<?php

namespace App\Entity;

use App\Repository\TrainerRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TrainerRepository::class)]
class Trainer
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $fullName = null;

    #[ORM\Column(length: 255)]
    private ?string $speciality = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $biography = null;

    /**
     * @var Collection<int, WorkoutClass>
     */
    #[ORM\OneToMany(targetEntity: WorkoutClass::class, mappedBy: 'trainer')]
    private Collection $workoutClasses;

    public function __construct()
    {
        $this->workoutClasses = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFullName(): ?string
    {
        return $this->fullName;
    }

    public function setFullName(string $fullName): static
    {
        $this->fullName = $fullName;

        return $this;
    }

    public function getSpeciality(): ?string
    {
        return $this->speciality;
    }

    public function setSpeciality(string $speciality): static
    {
        $this->speciality = $speciality;

        return $this;
    }

    public function getBiography(): ?string
    {
        return $this->biography;
    }

    public function setBiography(string $biography): static
    {
        $this->biography = $biography;

        return $this;
    }

    /**
     * @return Collection<int, WorkoutClass>
     */
    public function getWorkoutClasses(): Collection
    {
        return $this->workoutClasses;
    }

    public function addWorkoutClass(WorkoutClass $workoutClass): static
    {
        if (!$this->workoutClasses->contains($workoutClass)) {
            $this->workoutClasses->add($workoutClass);
            $workoutClass->setTrainer($this);
        }

        return $this;
    }

    public function removeWorkoutClass(WorkoutClass $workoutClass): static
    {
        if ($this->workoutClasses->removeElement($workoutClass)) {
            // set the owning side to null (unless already changed)
            if ($workoutClass->getTrainer() === $this) {
                $workoutClass->setTrainer(null);
            }
        }

        return $this;
    }
}
