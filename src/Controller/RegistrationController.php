<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\RegistrationFormType;
use App\Form\RegisterCompletionType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

class RegistrationController extends AbstractController
{
    #[Route('/register', name: 'app_register')]
    public function register(Request $request, UserPasswordHasherInterface $userPasswordHasher, Security $security, EntityManagerInterface $entityManager): Response
    {
        $user = new User();
        $form = $this->createForm(RegistrationFormType::class, $user, [
            'csrf_protection' => false,  // Désactiver CSRF
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var string $plainPassword */
            $plainPassword = $form->get('plainPassword')->getData();

            // encode the plain password
            $user->setPassword($userPasswordHasher->hashPassword($user, $plainPassword));

            $entityManager->persist($user);
            $entityManager->flush();

            $request->getSession()->set('register_user_id', $user->getId());

            $security->login($user, 'form_login', 'main');

            return $this->redirectToRoute('app_register_completion');
        }

        return $this->render('registration/register.html.twig', [
            'registrationForm' => $form,
        ]);
    }

    #[Route("/register/completion", name: 'app_register_completion')]
    public function registerCompletion(Request $request, Security $security, EntityManagerInterface $entityManager) {
        $userId = $request->getSession()->get('register_user_id');

        if (!$userId) {
            return $this->redirectToRoute('app_register');
        }

        $user = $entityManager->getRepository(User::class)->find($userId);

        $form = $this->createForm(RegisterCompletionType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $username = $form->get('username')->getData();

            $user->setUsername($username);

            $entityManager->flush();

            $request->getSession()->remove('register_user_id');

            return $this->redirectToRoute("app_mes_listes");
        }

        return $this->render('registration/register_completion.html.twig', [
            'completionForm' => $form,
        ]);
    }
}
