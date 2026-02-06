<?php

namespace App\Controller;

use App\Domain\Entity\User;
use App\Domain\Entity\Project;
use App\Domain\ValuesObject\ProjectName;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Form\ProjectFormType;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\ProjectRepository;
use Symfony\Component\HttpFoundation\Request;

final class ProjectController extends AbstractController
{

    public function __construct(
        private  EntityManagerInterface $entityManager
            ) {}

    #[Route('/project', name: 'app_project')]
    public function index(ProjectRepository $projectRepository): Response
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            return $this->redirectToRoute('app_login');
        }

        // Fetch owned projects
        $ownedProjects = $projectRepository->findBy(['owner' => $user]);
        
        // Fetch joined projects (assuming getJoinedProjects returns a Collection, we might want to convert to array or merge)
        $joinedProjects = $user->getJoinedProjects();

        // Merge or pass separately. Let's pass all unique projects the user has access to.
        // Actually, let's keep it simple: Show all projects where user is owner OR member.
        // But ProjectRepository finds by criteria.
        // Easiest is to use the user's relationship if mapped correctly, or a custom repository query.
        // Since we added 'members' to Project and 'joinedProjects' to User, we can use that.
        
        // Let's optimize:
        $projects = array_merge($ownedProjects, $joinedProjects->toArray());
        // Unique check might be needed if owner is also in members list (which we did in Project constructor)
        // In Project constructor: $this->members->add($owner);
        // So $joinedProjects should contain ALL projects including owned ones?
        // Let's check User mapping: mappedBy: 'members' in User.
        // In Project: inversedBy: 'joinedProjects'.
        // Wait, User::joinedProjects is mappedBy 'members' in Project.
        // Project::members is the owning side or inverse?
        // Project: #[ORM\ManyToMany(targetEntity: User::class, inversedBy: 'joinedProjects')] private Collection $members;
        // User: #[ORM\ManyToMany(targetEntity: Project::class, mappedBy: 'members')] private Collection $joinedProjects;
        // So Project operates the relation.
        // If we add owner to members in constructor, then $user->getJoinedProjects() should return everything!
        
        $projects = $user->getJoinedProjects();

        return $this->render('project/index.html.twig', [
            'projects' => $projects,
        ]);
    }

    #[Route('/project/create', name: 'app_project_create')]
    public function create(Request $request): Response
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            throw $this->createAccessDeniedException('You must be logged in to create a project.');
        }

        $dto = new \App\DTO\ProjectDTO();
        $form = $this->createForm(ProjectFormType::class, $dto);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Crée l'entité Project à partir du DTO
            $project = Project::create(new ProjectName($dto->name), $user);
            $this->entityManager->persist($project);
            $this->entityManager->flush();
            return $this->redirectToRoute('app_project');
        }

        return $this->render('project/create.html.twig', [
            'controller_name' => 'ProjectController',
            'form' => $form,
        ]);
    }

    #[Route('/project/{id}/invite', name: 'app_project_invite', methods: ['POST'])]
    public function invite(
        Request $request, 
        Project $project, 
        \App\Repository\UserRepository $userRepository,
        \App\Service\NotificationService $notificationService
    ): Response
    {
        $this->denyAccessUnlessGranted(\App\Security\Voter\ProjectVoter::INVITE, $project);

        $email = $request->request->get('email');
        if ($email) {
            $member = $userRepository->findOneBy(['email' => $email]);
            if ($member) {
                $project->addMember($member);
                $this->entityManager->flush();
                
                $notificationService->sendProjectInvitation($member, $project);
                
                $this->addFlash('success', 'User invited successfully.');
            } else {
                $this->addFlash('error', 'User not found.');
            }
        }

        return $this->redirectToRoute('app_project_tasks', ['id' => $project->id]);
    }
}
