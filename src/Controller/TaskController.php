<?php

namespace App\Controller;

use App\Application\Task\ChangeStatus\ChangeStatusCommand;
use App\Application\Task\ChangeStatus\ChangeStatusHandler;
use App\Application\Task\CreateTask\CreateTaskCommand;
use App\Application\Task\CreateTask\CreateTaskHandler;
use App\Domain\Entity\Project;
use App\Domain\Enum\TaskStatus;
use App\Form\TaskFormType;
use App\Repository\TaskRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class TaskController extends AbstractController
{
    #[Route('/project/{id}/tasks', name: 'app_project_tasks')]
    public function listAndCreate(
        Project $project,
        Request $request,
        CreateTaskHandler $createTaskHandler,
    ): Response {
        $this->denyAccessUnlessGranted(\App\Security\Voter\ProjectVoter::VIEW, $project);

        $form = $this->createForm(TaskFormType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();

            $createTaskHandler(new CreateTaskCommand(
                $project->id,
                $data['title'],
                $data['description'] ?? null,
            ));

            $this->addFlash('success', 'Task created successfully.');

            return $this->redirectToRoute('app_project_tasks', ['id' => $project->id]);
        }

        return $this->render('task/list.html.twig', [
            'project' => $project,
            'tasks' => $project->tasks(),
            'form' => $form,
        ]);
    }

    #[Route('/task/{id}/status/{status}', name: 'app_task_change_status', methods: ['POST'])]
    public function changeStatus(
        int $id,
        string $status,
        ChangeStatusHandler $changeStatusHandler,
        TaskRepository $taskRepository,
        Request $request,
    ): RedirectResponse {
        $task = $taskRepository->find($id);

        if (!$task) {
            $this->addFlash('error', 'Task not found.');
            return $this->redirectToRoute('app_project');
        }

        $this->denyAccessUnlessGranted(\App\Security\Voter\TaskVoter::CHANGE_STATUS, $task);

        try {
            $taskStatus = TaskStatus::from($status);
        } catch (\ValueError) {
            $this->addFlash('error', 'Invalid status.');

            return $this->redirectToRoute('app_project_tasks', ['id' => $task->project()->id]);
        }

        try {
            $changeStatusHandler(new ChangeStatusCommand($task->id, $taskStatus));
            if ($request->isXmlHttpRequest()) {
                return $this->json(['status' => 'success']);
            }
            $this->addFlash('success', 'Task status updated.');
        } catch (\DomainException $e) {
            if ($request->isXmlHttpRequest()) {
                return $this->json(['status' => 'error', 'message' => $e->getMessage()], 400);
            }
            $this->addFlash('error', $e->getMessage());
        }

        return $this->redirectToRoute('app_project_tasks', ['id' => $task->project()->id]);
    }

    #[Route('/task/{id}/assign/{userId}', name: 'app_task_assign', methods: ['POST'])]
    public function assignTask(
        int $id,
        int $userId,
        TaskRepository $taskRepository,
        \App\Repository\UserRepository $userRepository,
        \Doctrine\ORM\EntityManagerInterface $entityManager,
        \App\Service\NotificationService $notificationService,
        Request $request,
    ): Response {
        $task = $taskRepository->find($id);

        if (!$task) {
            if ($request->isXmlHttpRequest()) {
                return $this->json(['status' => 'error', 'message' => 'Task not found'], 404);
            }
            $this->addFlash('error', 'Task not found.');
            return $this->redirectToRoute('app_project');
        }

        $this->denyAccessUnlessGranted(\App\Security\Voter\TaskVoter::ASSIGN, $task);

        $assignee = $userRepository->find($userId);
        if (!$assignee) {
            if ($request->isXmlHttpRequest()) {
                return $this->json(['status' => 'error', 'message' => 'User not found'], 404);
            }
            $this->addFlash('error', 'User not found.');
            return $this->redirectToRoute('app_project_tasks', ['id' => $task->project()->id]);
        }

        // Check if assignee is a member of the project
        if (!$task->project()->members()->contains($assignee) && $task->project()->owner !== $assignee) {
            if ($request->isXmlHttpRequest()) {
                return $this->json(['status' => 'error', 'message' => 'User is not a member of this project'], 403);
            }
            $this->addFlash('error', 'User is not a member of this project.');
            return $this->redirectToRoute('app_project_tasks', ['id' => $task->project()->id]);
        }

        $task->assignTo($assignee);
        $entityManager->flush();

        $notificationService->sendTaskAssignment($assignee, $task);

        if ($request->isXmlHttpRequest()) {
            return $this->json([
                'status' => 'success',
                'assignee' => [
                    'id' => $assignee->id,
                    'email' => $assignee->email,
                    'initials' => strtoupper(substr($assignee->email, 0, 2)),
                ],
            ]);
        }

        $this->addFlash('success', 'Task assigned successfully.');
        return $this->redirectToRoute('app_project_tasks', ['id' => $task->project()->id]);
    }

    #[Route('/task/{id}/unassign', name: 'app_task_unassign', methods: ['POST'])]
    public function unassignTask(
        int $id,
        TaskRepository $taskRepository,
        \Doctrine\ORM\EntityManagerInterface $entityManager,
        Request $request,
    ): Response {
        $task = $taskRepository->find($id);

        if (!$task) {
            if ($request->isXmlHttpRequest()) {
                return $this->json(['status' => 'error', 'message' => 'Task not found'], 404);
            }
            $this->addFlash('error', 'Task not found.');
            return $this->redirectToRoute('app_project');
        }

        $this->denyAccessUnlessGranted(\App\Security\Voter\TaskVoter::ASSIGN, $task);

        $task->assignTo(null);
        $entityManager->flush();

        if ($request->isXmlHttpRequest()) {
            return $this->json(['status' => 'success']);
        }

        $this->addFlash('success', 'Task unassigned successfully.');
        return $this->redirectToRoute('app_project_tasks', ['id' => $task->project()->id]);
    }
}
