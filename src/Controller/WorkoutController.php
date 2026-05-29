<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Service\WorkoutService;

final class WorkoutController extends AbstractController
{
    #[Route('/workout', name: 'app_workout')]
    public function index(
        WorkoutService $workoutService
    ): Response
    {
        $workouts = $workoutService->getUpcomingWorkouts();
        
        return $this->render('workout/index.html.twig', [
            'workouts' => $workouts
        ]);
    }
}
