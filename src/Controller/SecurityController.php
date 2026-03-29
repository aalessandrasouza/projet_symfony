<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class SecurityController extends AbstractController
{
    #[Route(
        path: '/{_locale}/login',
        name: 'app_login',
        requirements: ['_locale' => '%app.supported_locales%'],
        defaults: ['_locale' => 'fr']
    )]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        // Récupère la dernière erreur d'authentification
        $error = $authenticationUtils->getLastAuthenticationError();

        // Récupère le dernier login saisi
        $lastUsername = $authenticationUtils->getLastUsername();

        // Affiche le formulaire de connexion
        return $this->render('security/login.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error,
        ]);
    }

    #[Route(
        path: '/{_locale}/logout',
        name: 'app_logout',
        requirements: ['_locale' => '%app.supported_locales%'],
        defaults: ['_locale' => 'fr']
    )]
    public function logout(): void
    {
        // Méthode jamais exécutée : interceptée par le firewall
        throw new \LogicException('Intercepted by Symfony firewall.');
    }
}
