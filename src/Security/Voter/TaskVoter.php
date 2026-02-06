<?php

namespace App\Security\Voter;

use App\Domain\Entity\Task;
use App\Domain\Entity\User;
use App\Domain\Entity\ProjectMember;
use App\Enum\ProjectRole;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

class TaskVoter extends Voter
{
    public const VIEW = 'TASK_VIEW';
    public const EDIT = 'TASK_EDIT';
    public const DELETE = 'TASK_DELETE';
    public const CHANGE_STATUS = 'TASK_CHANGE_STATUS';
    public const ASSIGN = 'TASK_ASSIGN';

    protected function supports(string $attribute, mixed $subject): bool
    {
        return in_array($attribute, [self::VIEW, self::EDIT, self::DELETE, self::CHANGE_STATUS, self::ASSIGN])
            && $subject instanceof Task;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?\Symfony\Component\Security\Core\Authorization\Voter\Vote $vote = null): bool
    {
        $user = $token->getUser();
        if (!$user instanceof User) {
            return false;
        }

        /** @var Task $task */
        $task = $subject;
        $project = $task->project();

        // Owner always has full access
        if ($project->owner === $user) {
            return true;
        }

        // Find membership
        $membership = $this->getMembership($task, $user);
        if (!$membership) {
            return false;
        }

        return match ($attribute) {
            self::VIEW => true,
            self::EDIT => in_array($membership->getRole(), [ProjectRole::OWNER, ProjectRole::ADMIN, ProjectRole::MEMBER]),
            self::DELETE => in_array($membership->getRole(), [ProjectRole::OWNER, ProjectRole::ADMIN]),
            self::CHANGE_STATUS => in_array($membership->getRole(), [ProjectRole::OWNER, ProjectRole::ADMIN, ProjectRole::MEMBER]),
            self::ASSIGN => in_array($membership->getRole(), [ProjectRole::OWNER, ProjectRole::ADMIN, ProjectRole::MEMBER]),
            default => false,
        };
    }

    private function getMembership(Task $task, User $user): ?ProjectMember
    {
        foreach ($task->project()->getProjectMembers() as $member) {
            if ($member->getUser() === $user) {
                return $member;
            }
        }
        return null;
    }
}
