<?php

namespace App\Controller;

use App\Repository\CategorieRepository;
use App\Repository\ProduitRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;
//use App\Service\BoutiqueService; // Import du service
#[Route(
    path: '/{_locale}/boutique',
    requirements: ['_locale' => '%app.supported_locales%'],
    defaults: ['_locale' => 'fr']
)]

class BoutiqueController extends AbstractController
{
    // Défini une route app_boutique_index pour l’URL /boutique
    #[Route(
        path: '', // L'URL auquel répondra cette action sera donc /test
        name: 'app_default_boutique',
    )]
    public function index(CategorieRepository $categorieRepository): Response
    {
        // afficher la liste des catégories de notre boutique.
        $categories = $categorieRepository ->findAll();

        // retourne le template en envoyant les données
        return $this->render('boutique/index.html.twig', [
            'categories' => $categories,
        ]);
    }

    // Définissez une route app_boutique_rayon d’URL /boutique/rayon/{idCategorie
    #[Route(
        path: '/rayon/{idCategorie}',
        name: 'app_default_rayon',
    )]

    public function rayon(int $idCategorie, CategorieRepository $categorieRepository, ProduitRepository $produitRepository): Response
    {
        // afficher la liste des produits appartenant à la catégorie idCategorie
        $produits = $produitRepository->findBy(array('categorie' => $idCategorie));

        $categorie = $categorieRepository->find($idCategorie);

        return $this->render('boutique/rayon.html.twig', [
            'produits' => $produits,
            'categorie' => $categorie,
        ]);
    }

    //2.3 – Champ de recherche dans la barre de navigation
    #[Route(
        path: '/chercher',
        name: 'app_boutique_chercher',
       // requirements: ['recherche' => '.+'], // regexp pour avoir tous les car, / compris
       // defaults: ['recherche' => ''],
    )]
    public function chercher(Request $request, ProduitRepository $produitRepository) : Response
    {
        //Initialisation de la recherche
        //Résultat l'ensemble des produits
        $recherche="";

        //verification de l'envoi du formulaire en POST et verification de l'existence du parametre
        // et recuperation de la chaine de caracteres a chercher
        if ($request->isMethod('POST')
            && $request->request->has('searchString')){

            $recherche = $request->request->get('searchString');
        }
        /*else{
            throw new NotFoundHttpException("Recherche inconnue");
        }*/

        //recupere les produits associés à la recherche
       // $produits = $boutiqueService->findProduitsByLibelleOrTexte($recherche); antes de usar a base de dados
        // select * from $produit where libelle like '%nom%';
        $produits = $produitRepository->findByLibelleOrTexte($recherche);

       // $produits = $produitRepository->findBy(array('nom' => $recherche));


        return $this->render('boutique/chercher.html.twig', [
            'produits' => $produits,
            'recherche' => $recherche,
        ]);
    }

    //Partie TP NOTÉ

    #[Route(
        path: '/produit/{idProduit}',
        name: 'app_boutique_produit',
    )]
    public function produit(int $idProduit, ProduitRepository $produitRepository): Response
    {
        // Récupère le produit
        $produit = $produitRepository->find($idProduit);

        // Vérifie qu'il existe
        if (!$produit) {
            throw $this->createNotFoundException("Produit introuvable.");
        }

        // Affiche la page détail
        return $this->render('boutique/produit.html.twig', [
            'produit' => $produit,
        ]);
    }



}
