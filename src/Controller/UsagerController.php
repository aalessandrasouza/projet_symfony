<?php

namespace App\Controller;

use App\Entity\Usager;
use App\Form\UsagerType;
use App\Repository\UsagerRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[Route(
    path: '/{_locale}/usager',
    requirements: ['_locale' => '%app.supported_locales%'],
    defaults: ['_locale' => 'fr']
)]
final class UsagerController extends AbstractController
{
    #[Route(name: 'app_usager_index', methods: ['GET'])]
    public function index(): Response
    {
        return $this->render('usager/index.html.twig', [
            'usager' => $this->getUser(),
        ]);
    }

    #[Route('/new', name: 'app_usager_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, UserPasswordHasherInterface $passwordHasher): Response
    {
        $usager = new Usager();
        $form = $this->createForm(UsagerType::class, $usager);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $hashedPassword = $passwordHasher->hashPassword($usager, $usager->getPassword());
            $usager->setPassword($hashedPassword);
            $usager->setRoles(["ROLE_CLIENT"]);

            $entityManager->persist($usager);
            $entityManager->flush();

            return $this->redirectToRoute('app_login');
        }

        return $this->render('usager/new.html.twig', [
            'usager' => $usager,
            'form' => $form,
        ]);
    }

    #[Route('/commandes', name: 'app_usager_commandes')]
    public function commandes(): Response
    {
        $usager = $this->getUser();

        if (!$usager) {
            return $this->redirectToRoute('app_login');
        }

        return $this->render('usager/commandes.html.twig', [
            'usager' => $usager,
            'commandes' => $usager->getCommandes(),
        ]);
    }

    #[Route('/mon-compte', name: 'app_usager_mon_compte')]
    public function monCompte(): Response
    {
        return $this->render('usager/index.html.twig', [
            'usager' => $this->getUser(),
        ]);
    }

    #[Route('/commande/{id}', name: 'app_usager_unecommande')]
    public function uneCommande(\App\Entity\Commande $commande): Response
    {
        if ($commande->getUsager() !== $this->getUser()) {
            throw $this->createAccessDeniedException("Accès interdit.");
        }

        return $this->render('usager/unecommande.html.twig', [
            'commande' => $commande,
        ]);
    }


}
