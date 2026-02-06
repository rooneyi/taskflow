<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class TaskControllerTest extends WebTestCase
{
    public function testAssignTask(): void
    {
        $client = static::createClient();
        $user = $this->createUserAndLogin($client);
        $project = $this->createProjectWithMember($user);
        $task = $this->createTask($project);
        $client->request('POST', '/task/' . $task->id . '/assign/' . $user->id);
        $this->assertResponseRedirects('/project/' . $project->id . '/tasks');
        // Vérifie que la tâche est bien assignée
        $this->assertTrue($task->assignedTo === $user);
    }

    private function createUserAndLogin($client)
    {
        $entityManager = $client->getContainer()->get('doctrine')->getManager();
        $user = new \App\Domain\Entity\User('test@example.com', 'hashedpassword', ['ROLE_USER']);
        $entityManager->persist($user);
        $entityManager->flush();
        $client->loginUser($user);
        return $user;
    }

    private function createProjectWithMember($user)
    {
        $entityManager = $this->getContainer()->get('doctrine')->getManager();
        $project = new \App\Domain\Entity\Project(
            new \App\Domain\ValuesObject\ProjectName('Test Project'),
            $user
        );
        $entityManager->persist($project);
        $entityManager->flush();
        return $project;
    }

    private function createTask($project)
    {
        $entityManager = $this->getContainer()->get('doctrine')->getManager();
        $task = new \App\Domain\Entity\Task(
            'Test Task',
            null,
            \App\Domain\Enum\TaskStatus::TODO,
            $project,
            null
        );
        $entityManager->persist($task);
        $entityManager->flush();
        return $task;
    }
}
