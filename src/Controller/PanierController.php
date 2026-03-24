<?php


declare(strict_types=1);

namespace App\Controller;

use App\Service\PanierService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;
use App\Service\BoutiqueService;

#[Route(
    path: '{_locale}/panier',
    requirements: ['_locale' => '%app.supported_locales%'],
    defaults: ['_locale' => 'fr'])]

class PanierController extends AbstractController
{
    #[Route(
        path: '',
        name: 'app_panier_index',
    )]
    public function index(PanierService $panierService): Response
    {
        //Récupérer les infos du tableau
        $contenu = $panierService->getContenu();

        //Renvoyer le montant total du panier
        $prixTotal = $panierService->getTotal();

        //Renvoyer le nombre de produits dans le panier
        $nombreProduits = $panierService->getNombreProduits();

        return $this->render('panier/index.html.twig', [
            'contenu' => $contenu,
            'prixTotal' => $prixTotal,
            'nombreProduits' => $nombreProduits]);
    }

    #[Route(
        path: '/ajouter/{idProduit}/{quantite}',
        name: 'app_panier_ajouter',
    )]
    public function ajouter(PanierService $panierService, int $idProduit, int $quantite): Response
    {
        //Ajouter un produit
        $panierService->ajouterProduit($idProduit, $quantite);

        return $this->redirectToRoute('app_panier_index');
    }

    #[Route(
        path: '/enlever/{idProduit}/{quantite}',
        name: 'app_panier_enlever',
    )]
    public function enlever(PanierService $panierService, int $idProduit, int $quantite): Response
    {
        //Enlever un produit
        $panierService->enleverProduit($idProduit, $quantite);

        return $this->redirectToRoute('app_panier_index');
    }

    #[Route(
        path: '/supprimer/{idProduit}',
        name: 'app_panier_supprimer',
    )]
    public function supprimer(PanierService $panierService, int $idProduit): Response
    {
        //Supprimer produit
        $panierService->supprimerProduit($idProduit);

        return $this->redirectToRoute('app_panier_index');
    }

    #[Route(
        path: '/vider',
        name: 'app_panier_vider',
    )]
    public function vider(PanierService $panierService): Response
    {
        //Vider panier
        $panierService->vider();

        return $this->redirectToRoute('app_panier_index');
    }


}
