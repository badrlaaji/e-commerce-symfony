<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\RegistrationType;
use App\Service\RegistrationService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class SecurityController extends AbstractController
{
    #[Route('/login', name: 'login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        $erreur       = $authenticationUtils->getLastAuthenticationError();
        $dernierEmail = $authenticationUtils->getLastUsername();

        return $this->render('login.html.twig', [
            'last_error' => $erreur,
            'last_email' => $dernierEmail,
        ]);
    }

    #[Route('/logout', name: 'logout')]
    public function logout(): void {}

    #[Route('/register', name: 'register')]
    public function register(Request $request, RegistrationService $registrationService): Response
    {
        $user = new User();
        $form = $this->createForm(RegistrationType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $plainPassword = $form->get('plainPassword')->getData();
            $registrationService->register($user, $plainPassword);

            $this->addFlash('success', 'Compte créé ! Vous pouvez vous connecter.');

            return $this->redirectToRoute('login');
        }

        return $this->render('registration/register.html.twig', [
            'form' => $form,
        ]);
    }
}
