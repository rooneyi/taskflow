<?php

namespace App\Controller;

use App\Domain\Entity\User;
use App\Repository\TaskRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MyTasksController extends AbstractController
{
    #[Route('/my-tasks', name: 'app_my_tasks')]
    public function index(TaskRepository $taskRepository): Response
    {
        /** @var User $user */
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        $tasks = $taskRepository->findBy(['assignedTo' => $user]);

        return $this->render('my_tasks/index.html.twig', [
            'tasks' => $tasks,
        ]);
    }
}
