<?php

namespace App\Controller;

use App\Entity\Project;
use App\Entity\ProjectLanguagesToTranslate;
use App\Form\ProjectFormType;
use App\Repository\LanguagesRepository;
use App\Service\CsvReaderService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use LeagueCsvReader;
use LeagueCsvStatement;
use App\Entity\UserLanguages;
use App\Entity\SourceTraduit;

class ProjectController extends AbstractController
{
    #[Route('/project', name: 'app_project')]
    public function index(Request $request, EntityManagerInterface $entityManager, LanguagesRepository $languages): Response
    {
        $project = new Project();
        $project->setUser($this->getUser());
        $createdAt = new \DateTimeImmutable();
        $project->setCreatedAt($createdAt);
        $form = $this->createForm(ProjectFormType::class, $project);
        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid()){

            $languagesToTranslate = $request->request->all()['project_form']['languages']; 

            $project->saveEntity($entityManager);

            foreach ($languagesToTranslate as $value) {
                $oneLanguage = $languages->findBy(array('id' => $value));
                $projectLanguages = new ProjectLanguagesToTranslate();
                $projectLanguages->setProjectId($project); 
                $projectLanguages->setLanguagesId($oneLanguage[0]);
                $projectLanguages->saveEntity($entityManager);
            }

            return $this->redirectToRoute('show_my_projects');
        }

        return $this->render('project/createProject.html.twig', [
           'form' => $form,
        ]);
    }

    #[Route('/project/{project_id}', name: 'show_project')]
    public function showProjectPage(int $project_id, EntityManagerInterface $entityManager): Response
    {
        $project = $entityManager->getRepository(Project::class)->find($project_id);

        $user = $this->getUser();
        $userId = $user->getId();

        if (!$project) {
            throw $this->createNotFoundException('Project not found.');
        }

        $sources = $project->getSources();

        return $this->render('project/project.html.twig', [
            'project' => $project,
            'sources' => $sources,
            'userId' => $userId
        ]);
    }

    #[Route('/my-projects-list', name: 'show_my_projects')]
    public function showAllProjectsPage(EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();
    
        $projects = $entityManager->getRepository(Project::class)->findBy(['user' => $user]);
        $languagesToTranslate = $entityManager->getRepository(ProjectLanguagesToTranslate::class)->findAll();
    
        return $this->render('project/projects-list.html.twig', [
            'projects' => $projects,
            'languageToTranslate' => $languagesToTranslate
        ]);
    }

    #[Route('/project/{project_id}/delete', name: 'delete_project')]
    public function deleteProject(int $project_id, EntityManagerInterface $entityManager): Response
    {
        $project = $entityManager->getRepository(Project::class)->find($project_id);

        if (!$project) {
            throw $this->createNotFoundException('Project not found.');
        }

        $project->removeProject($entityManager);

        return $this->redirectToRoute('show_my_projects');
    }

    #[Route('/projects-to-translate', name: 'projects_to_translate')]
    public function showProjectsToTranslate( EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();
        $userLanguagesRepository = $entityManager->getRepository(UserLanguages::class);
        $userLanguages = $userLanguagesRepository->findBy(['user' => $user]);
        
        $languages = [];
        foreach ($userLanguages as $userLanguage)
        {
            $languages[] = $userLanguage->getLanguage()->getId();
        }

        $projects = $entityManager->getRepository(Project::class)->findBy(['language' => $languages]);

        return $this->render('project/projects-to-translate.html.twig', [
            'projects' => $projects,
        ]);
    }

    #[Route('/project/{project_id}/dashboard', name: 'project_dashboard')]
    public function showProjectDashboard(int $project_id, EntityManagerInterface $entityManager): Response
    {
        $project = $entityManager->getRepository(Project::class)->find($project_id);
        $user = $this->getUser();
        
        if (!$project) {
            throw $this->createNotFoundException('Project not found.');
        }

        if ($project->getUser() !== $user) {
            throw $this->createNotFoundException('Not Authorized.');
        }
        
        $sources = $project->getSources();
        $sourcesCount = count($sources);
        $sourcesTranslated = [];

        foreach ($sources as $source) {
            $translatedSources = $entityManager->getRepository(SourceTraduit::class)->findBy(['source' => $source]);
            $sourcesTranslated = array_merge($sourcesTranslated, $translatedSources);
        }
        
        $sourcesTranslatedCount = count($sourcesTranslated);

        return $this->render('project/project-dashboard.html.twig', [
            'project' => $project,
            'sources' => $sources,
            'sourcesCount' => $sourcesCount,
            'sourcesTranslatedCount' => $sourcesTranslatedCount,
        ]);
    }
}
