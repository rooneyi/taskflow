<?php

namespace App\Controller;

use App\Application\Task\ChangeStatus\ChangeStatusCommand;
use App\Application\Task\ChangeStatus\ChangeStatusHandler;
use App\Application\Task\CreateTask\CreateTaskCommand;
use App\Application\Task\CreateTask\CreateTaskHandler;
use App\Entity\Project;
use App\Enum\TaskStatus;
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

        try {
            $taskStatus = TaskStatus::from($status);
        } catch (\ValueError) {
            $this->addFlash('error', 'Invalid status.');

            return $this->redirectToRoute('app_project_tasks', ['id' => $task->project()->id]);
        }

        try {
            $changeStatusHandler(new ChangeStatusCommand($task->id, $taskStatus));
            $this->addFlash('success', 'Task status updated.');
        } catch (\DomainException $e) {
            $this->addFlash('error', $e->getMessage());
        }

        return $this->redirectToRoute('app_project_tasks', ['id' => $task->project()->id]);
    }
}
