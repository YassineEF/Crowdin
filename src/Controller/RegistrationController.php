<?php

namespace App\Controller;

use App\Entity\User;
use App\Entity\UserLanguages;
use App\Form\RegistrationFormType;
use App\Repository\LanguagesRepository;
use App\Security\EmailVerifier;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mime\Address;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Contracts\Translation\TranslatorInterface;
use SymfonyCasts\Bundle\VerifyEmail\Exception\VerifyEmailExceptionInterface;
use Doctrine\DBAL\Connection;
use App\Entity\Languages;

class RegistrationController extends AbstractController
{
    private EmailVerifier $emailVerifier;
    private Connection $connection;

    public function __construct(EmailVerifier $emailVerifier, Connection $connection)
    {
        $this->emailVerifier = $emailVerifier;
        $this->connection = $connection;
    }

    #[Route('/register', name: 'app_register')]
    public function register(Request $request, UserPasswordHasherInterface $userPasswordHasher, EntityManagerInterface $entityManager, LanguagesRepository $languages): Response
    {
        $user = new User();
        // $languages = $languages->findAll();
        $createdAt = new \DateTimeImmutable();
        $user->setCreatedAt($createdAt);
        $form = $this->createForm(RegistrationFormType::class, $user);
        
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            //we get the language selected by the new user 
            $languagesUser = $request->request->all()['registration_form']['languages']; 

            //set if the user is a traductor or not
            if(sizeof($languagesUser) > 1){
                $user->setIsTraductor(1);
            }else{
                $user->setIsTraductor(0);
            }

            $user->setPassword(
                $userPasswordHasher->hashPassword(
                    $user,
                    $form->get('plainPassword')->getData()
                )
            );

            $user->saveEntity($entityManager);

            //save all the language for a user 
            foreach ($languagesUser as $value) {
                $oneLanguage = $languages->findBy(array('id' => $value));
                $userLanguages = new UserLanguages();
                $userLanguages->setUser($user); 
                $userLanguages->setLanguage($oneLanguage[0]);
                $userLanguages->saveEntity($entityManager);
            }

            return $this->redirectToRoute('app_main');
        }

        return $this->render('registration/register.html.twig', [
            'registrationForm' => $form->createView()
        ]);
    }

    #[Route('/verify/email', name: 'app_verify_email')]
    public function verifyUserEmail(Request $request, TranslatorInterface $translator): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        // validate email confirmation link, sets User::isVerified=true and persists
        try {
            $this->emailVerifier->handleEmailConfirmation($request, $this->getUser());
        } catch (VerifyEmailExceptionInterface $exception) {
            $this->addFlash('verify_email_error', $translator->trans($exception->getReason(), [], 'VerifyEmailBundle'));

            return $this->redirectToRoute('app_register');
        }

        // @TODO Change the redirect on success and handle or remove the flash message in your templates
        $this->addFlash('success', 'Your email address has been verified.');

        return $this->redirectToRoute('app_register');
    }
}
