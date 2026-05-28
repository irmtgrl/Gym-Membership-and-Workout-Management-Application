<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\MembershipPlan;
use App\Entity\Trainer;
use App\Entity\WorkoutClass;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // ==================================================
        //     MEMBERSHIP PLANS
        // ==================================================

        $membershipsData = [
            'basicMembership' => [
                'name' => 'basic',
                'price' => 29,
                'durationMonths' => 1
            ],
            'premiumMembership' => [
                'name' => 'premium',
                'price' => 59,
                'durationMonths' => 6
            ],
            'eliteMembership' => [
                'name' => 'elite',
                'price' => 99,
                'durationMonths' => 12
            ],
        ];

        $memberships = [];

        foreach($membershipsData as $key => $value) {
            $membership = new MembershipPlan();
            $membership->setName($value['name']);
            $membership->setPrice($value['price']);
            $membership->setDurationMonths($value['durationMonths']);

            $manager->persist($membership);
            $memberships[$key] = $membership;
        }

        // ==================================================
        //     TRAINERS
        // ==================================================

        $trainersData = [
            'trainer1' => [
                'fullName' => 'Sarah Johnson',
                'speciality' => 'Cardio',
                'biography' => 'Sarah is a 26 year old trainer. She loves painting and going for a walk.'
            ],
            'trainer2' => [
                'fullName' => 'Mike Carter',
                'speciality' => 'Yoga',
                'biography' => 'Mike really loves ice cream and birdwatching'
            ],
            'trainer3' => [
                'fullName' => 'Emma Davis',
                'speciality' => 'HIIT',
                'biography' => 'Emma has two dogs and four kittens, and wants to live in a farm one day.'
            ],
        ];

        $trainers = [];

        foreach($trainersData as $key => $value) {
            $trainer = new Trainer();
            $trainer->setFullName($value['fullName']);
            $trainer->setSpeciality($value['speciality']);
            $trainer->setBiography($value['biography']);

            $manager->persist($trainer);
            $trainers[$key] = $trainer;
        }

        // ==================================================
        //     WORKOUT CLASSES
        // ==================================================

        $workoutsData = [
            'yoga' => [
                'title' => 'Morning yoga',
                'description' => 'Relaxing morning yoga session focused on breathing, flexibility, and core alignment.',
                'duration' => 60,
                'capacity' => 20,
                'scheduledAt' => new \DateTime('+1 day'),
                'trainerKey' => 'trainer2',
            ],
            'hiit' => [
                'title' => 'HIIT Burn',
                'description' => 'High-intensity interval training designed to spike your heart rate and burn maximum calories.',
                'duration' => 45,
                'capacity' => 15,
                'scheduledAt' => new \DateTime('+2 days 10:00:00'),
                'trainerKey' => 'trainer3',
            ],
            'strength' => [
                'title' => 'Strength Fundamentals',
                'description' => 'Form-focused weightlifting session covering squats, deadlifts, and foundational power movements.',
                'duration' => 90,
                'capacity' => 12,
                'scheduledAt' => new \DateTime('+3 days 14:30:00'),
                'trainerKey' => 'trainer1',
            ],
        ];

        foreach($workoutsData as $key => $value) {
            $workout = new WorkoutClass();
            $workout->setTitle($value['title']);
            $workout->setDescription($value['description']);
            $workout->setDuration($value['duration']);
            $workout->setCapacity($value['capacity']);
            $workout->setScheduledAt($value['scheduledAt']);
            
            $assignedTrainer = $trainers[$value['trainerKey']];
            $workout->setTrainer($assignedTrainer);

            $manager->persist($workout);
        }

        $manager->flush();
    }
}
