<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\UserLanguages;
use App\Repository\UserLanguagesRepository;
use App\Entity\Languages;

class UserController extends AbstractController
{
    #[Route('/profile', name: 'user_profile')]
    public function userProfile(EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();
        $userLanguagesRepository = $entityManager->getRepository(UserLanguages::class);
        $userLanguages = $userLanguagesRepository->findBy(['user' => $user]);

        return $this->render('user/profile.html.twig', [
            'user' => $user,
            'userLanguages' => $userLanguages,
        ]);
    }

    #[Route('/profile/edit', name: 'user_profile_edit')]
    public function editProfile(Request $request, EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();
        $userLanguagesRepository = $entityManager->getRepository(UserLanguages::class);
        $languagesOptions = $entityManager->getRepository(Languages::class)->findAll();
        $userLanguageIds = [];
        
        if (!$user)
        {
            throw $this->createNotFoundException('User not found.');
        }

        $userLanguages = $userLanguagesRepository->findBy(['user' => $user]);

        foreach ($userLanguages as $userLanguage)
        {
            $userLanguageIds[] = $userLanguage->getLanguage()->getId();
        }
    
        if ($request->isMethod('POST'))
        {
            $requestData = $request->request->all();
            $selectedLanguageIds = $requestData['languages'] ?? [];

            $languagesToRemove = array_diff($userLanguageIds, $selectedLanguageIds);


            foreach ($userLanguages as $userLanguage)
            {
                $languageId = $userLanguage->getLanguage()->getId();

                if (in_array($languageId, $languagesToRemove))
                {
                    $userLanguage->removeLanguage($entityManager);
                }
            }

            foreach ($selectedLanguageIds as $languageId)
            {
                if (!in_array($languageId, $userLanguageIds))
                {
                    $language = $entityManager->getRepository(Languages::class)->find($languageId);

                    if ($language)
                    {
                        $userLanguage = new UserLanguages();
                        $userLanguage->setUser($user);
                        $userLanguage->setLanguage($language);
                        $userLanguage->saveEntity($entityManager);
                    }
                }
            }

            if (count($selectedLanguageIds) >= 2)
            {
                $user->setIsTraductor(1);
            } 
            else 
            {
                $user->setIsTraductor(0);
            }
    
            $user->setFirstname($request->request->get('firstname'));
            $user->setLastname($request->request->get('lastname'));
            $user->setDescription($request->request->get('description'));
    
            return $this->redirectToRoute('user_profile');
        }

        return $this->render('user/update.html.twig', [
            'user' => $user,
            'languagesOptions' => $languagesOptions,
            'selectedLanguages' => $userLanguageIds,
        ]);
    }    
}
