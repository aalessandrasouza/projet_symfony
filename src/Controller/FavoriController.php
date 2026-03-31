<?php

namespace App\Controller;

use App\Entity\Produit;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;


#[Route(
    path: '/{_locale}',
    requirements: ['_locale' => '%app.supported_locales%'],
    defaults: ['_locale' => 'fr']
)]
final class FavoriController extends AbstractController
{
    #[Route('/mes-favoris', name: 'app_favoris')]
    public function index(): Response
    {
        $user = $this->getUser();
        if (!$user) {
            // pas connecté → redirection vers login
            return $this->redirectToRoute('app_login');
        }

        return $this->render('favori/index.html.twig', [
            'favoris' => $user->getFavoris(),
        ]);
    }

    #[Route('/favori/ajouter/{id}', name: 'app_favori_add')]
    public function add(Produit $produit, EntityManagerInterface $em, Request $request): Response
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        $user->addFavori($produit);
        $em->persist($user);
        $em->flush();

        return $this->redirectToRoute('app_boutique_produit', [
            '_locale'   => $request->getLocale(),
            'idProduit' => $produit->getId(),
        ]);
    }

    #[Route('/favori/supprimer/{id}', name: 'app_favori_remove')]
    public function remove(Produit $produit, EntityManagerInterface $em, Request $request): Response
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        $user->removeFavori($produit);
        $em->persist($user);
        $em->flush();

        return $this->redirectToRoute('app_favoris', [
            '_locale' => $request->getLocale(),
        ]);
    }

}
