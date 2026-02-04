<?php

namespace App\Controller;

use App\Entity\User;
use App\Entity\Project;
use App\Entity\ValuesObject\ProjectName;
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
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        $projects = $projectRepository->findBy(['owner' => $user]);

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
}
