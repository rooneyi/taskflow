<?php

namespace App\Service;

use App\Domain\Entity\Project;
use App\Domain\Entity\Task;
use App\Domain\Entity\User;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;

class NotificationService
{
    public function __construct(
        private MailerInterface $mailer
    ) {}

    public function sendProjectInvitation(User $member, Project $project): void
    {
        $email = (new TemplatedEmail())
            ->from(new Address('noreply@taskflow.com', 'TaskFlow'))
            ->to($member->email)
            ->subject(sprintf('You have been invited to join the project "%s"', $project->name->value()))
            ->htmlTemplate('emails/project_invitation.html.twig')
            ->context([
                'project' => $project,
                'user' => $member,
            ]);

        $this->mailer->send($email);
    }

    public function sendTaskAssignment(User $assignee, Task $task): void
    {
        $email = (new TemplatedEmail())
            ->from(new Address('noreply@taskflow.com', 'TaskFlow'))
            ->to($assignee->email)
            ->subject(sprintf('New task assigned: %s', $task->title))
            ->htmlTemplate('emails/task_assignment.html.twig')
            ->context([
                'task' => $task,
                'user' => $assignee,
            ]);

        $this->mailer->send($email);
    }
}
