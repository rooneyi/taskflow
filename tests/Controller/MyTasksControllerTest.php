<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class MyTasksControllerTest extends WebTestCase
{
    public function testMyTasksPageRequiresLogin(): void
    {
        $client = static::createClient();
        $client->request('GET', '/my-tasks');
        $this->assertResponseRedirects('/login');
    }

    public function testMyTasksPageShowsAssignedTasks(): void
    {
        $client = static::createClient();
        $user = $this->createUserAndLogin($client);
        $task = $this->createTaskAssignedTo($user);
        $client->request('GET', '/my-tasks');
        $this->assertSelectorTextContains('h1', 'My Tasks');
        $this->assertSelectorTextContains('span', $task->title);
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

    private function createTaskAssignedTo($user)
    {
        $entityManager = $this->getContainer()->get('doctrine')->getManager();
        $project = $this->createProjectWithMember($user);
        $task = new \App\Domain\Entity\Task(
            'Test Task',
            null,
            \App\Domain\Enum\TaskStatus::TODO,
            $project,
            $user
        );
        $entityManager->persist($task);
        $entityManager->flush();
        return $task;
    }
}
