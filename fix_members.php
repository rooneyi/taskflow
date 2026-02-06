<?php

require_once 'vendor/autoload.php';

use App\Kernel;
use App\Entity\Project;
use App\Entity\ProjectMember;
use App\Enum\ProjectRole;
use Symfony\Component\Dotenv\Dotenv;

(new Dotenv())->bootEnv(__DIR__.'/.env');

$kernel = new Kernel($_SERVER['APP_ENV'], (bool) $_SERVER['APP_DEBUG']);
$kernel->boot();

$container = $kernel->getContainer();
$entityManager = $container->get('doctrine')->getManager();

$projects = $entityManager->getRepository(Project::class)->findAll();
print "Found " . count($projects) . " projects.\n";

foreach ($projects as $project) {
    $members = $project->getProjectMembers();
    $hasOwner = false;
    foreach ($members as $member) {
        if ($member->getUser() === $project->owner) {
            $hasOwner = true;
            break;
        }
    }

    if (!$hasOwner) {
        print "Fixing project '{$project->name->value}' (ID: {$project->id}) - adding owner {$project->owner->email} as OWNER member.\n";
        $projectMember = new ProjectMember($project, $project->owner, ProjectRole::OWNER);
        $entityManager->persist($projectMember);
    }
}

$entityManager->flush();
print "Data fix complete.\n";
