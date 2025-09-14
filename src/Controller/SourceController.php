<?php

namespace App\Controller;

use App\Entity\Project;
use App\Entity\Source;
use App\Entity\SourceTraduit;
use App\Form\SourceTraduitFormType;
use App\Form\SourceFormType;
use App\Form\ProjectFormType;
use App\Service\CsvReaderService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use LeagueCsvReader;
use LeagueCsvStatement;

class SourceController extends AbstractController
{
    #[Route('/project/{project_id}/upload-csv', name: 'upload_csv')]
    public function uploadCsv(int $project_id, Request $request, CsvReaderService $csvReaderService, EntityManagerInterface $entityManager): Response
    {
        $project = $entityManager->getRepository(Project::class)->find($project_id);

        if (!$project) {
            throw $this->createNotFoundException('Project not found.');
        }

        $csvFile = $request->files->get('file');

        if ($csvFile !== null) {
            $csvData = $csvReaderService->readCsvFile($csvFile->getPathname());
            $csvReaderService->saveCsvDataToSourceTable($csvData, $project);
        }

        return $this->redirectToRoute('show_project', ['project_id' => $project_id]);
    }

    #[Route('/project/{project_id}/add-source', name: 'add_source')]
    public function addSource(int $project_id, Request $request, EntityManagerInterface $entityManager): Response
    {
        $project = $entityManager->getRepository(Project::class)->find($project_id);

        if (!$project) {
            throw $this->createNotFoundException('Project not found.');
        }

        $source = new Source();
        $form = $this->createForm(SourceFormType::class, $source);
        $form->handleRequest($request);
        $source->setIsBlocked(0);

        if ($form->isSubmitted()) {
            $source->setProject($project);
            $source->saveEntity($entityManager);

            return $this->redirectToRoute('show_project', ['project_id' => $project_id]);
        }

        return $this->render('source/add_source.html.twig', [
            'form' => $form->createView(),
            'project' => $project,
        ]);
    }

    #[Route('/source/translate/{source_id}', name: 'translate_source')]
    public function translateSource(int $source_id, Request $request, EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();
        $newSourceTranslated = new SourceTraduit();
        $source = $entityManager->getRepository(Source::class)->find($source_id);
        $form = $this->createForm(SourceTraduitFormType::class, $newSourceTranslated);
        $form->handleRequest($request);    
    
        if ($form->isSubmitted()) {
            $newSourceTranslated->setSource($source);
            $newSourceTranslated->setLanguage($form->get('language')->getData());
            $newSourceTranslated->setUser($user);
            
            $newSourceTranslated->saveEntity($entityManager);
            
            return $this->redirectToRoute('show_project', ['project_id' => $source->getProject()->getId()]);
        }

        if (!$user) {
            return $this->redirectToRoute('app_login');
        } elseif ($user && $user->isIsTraductor() == 0) {
            return $this->redirectToRoute('show_project', ['project_id' => $source->getProject()->getId()]);
        } {
            return $this->render('source/translate_source.html.twig', [
                'form' => $form->createView(),
                'source' => $source,
            ]);
        }
    }

    #[Route('/source/translations/{source_id}', name: 'show_source_translations')]
    public function showSourceTranslations(int $source_id, EntityManagerInterface $entityManager): Response
    {
        $source = $entityManager->getRepository(Source::class)->find($source_id);
        $sourceTraduits = $entityManager->getRepository(SourceTraduit::class)->findBy(['source' => $source]);

        return $this->render('source/show_source_translations.html.twig', [
            'source' => $source,
            'sourceTraduits' => $sourceTraduits,
        ]);
    }

    #[Route('/source/block_source/{source_id}', name: 'block_source')]
    public function blockSource(int $source_id, EntityManagerInterface $entityManager): Response
    {
        $source = $entityManager->getRepository(Source::class)->find($source_id);

        if($source->isIsBlocked()){
            $source->setIsBlocked(false);
        } else {
            $source->setIsBlocked(true);
        }

        $source->saveEntity($entityManager);
        // $sourceTraduits = $entityManager->getRepository(SourceTraduit::class)->findBy(['source' => $source]);

        // return $this->render('source/show_source_translations.html.twig', [
        //     'source' => $source,
        //     'sourceTraduits' => $sourceTraduits,
        // ]);
        return $this->redirectToRoute('show_my_projects');
    }
}
