<?php

namespace App\Security\Voter;

use App\Domain\Entity\Project;
use App\Domain\Entity\ProjectMember;
use App\Domain\Entity\User;
use App\Enum\ProjectRole;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

class ProjectVoter extends Voter
{
    public const VIEW = 'PROJECT_VIEW';
    public const EDIT = 'PROJECT_EDIT';
    public const DELETE = 'PROJECT_DELETE';
    public const INVITE = 'PROJECT_INVITE';
    public const MANAGE_MEMBERS = 'PROJECT_MANAGE_MEMBERS';

    protected function supports(string $attribute, mixed $subject): bool
    {
        return in_array($attribute, [self::VIEW, self::EDIT, self::DELETE, self::INVITE, self::MANAGE_MEMBERS])
            && $subject instanceof Project;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?\Symfony\Component\Security\Core\Authorization\Voter\Vote $vote = null): bool
    {
        $user = $token->getUser();
        if (!$user instanceof User) {
            return false;
        }

        /** @var Project $project */
        $project = $subject;

        // Owner always has full access
        if ($project->owner === $user) {
            return true;
        }

        // Find membership
        $membership = $this->getMembership($project, $user);
        if (!$membership) {
            return false;
        }

        return match ($attribute) {
            self::VIEW => true, // Any member can view
            self::EDIT => in_array($membership->getRole(), [ProjectRole::OWNER, ProjectRole::ADMIN]),
            self::DELETE => $membership->getRole() === ProjectRole::OWNER,
            self::INVITE => in_array($membership->getRole(), [ProjectRole::OWNER, ProjectRole::ADMIN]),
            self::MANAGE_MEMBERS => in_array($membership->getRole(), [ProjectRole::OWNER, ProjectRole::ADMIN]),
            default => false,
        };
    }

    private function getMembership(Project $project, User $user): ?ProjectMember
    {
        foreach ($project->getProjectMembers() as $member) {
            if ($member->getUser() === $user) {
                return $member;
            }
        }
        return null;
    }
}
