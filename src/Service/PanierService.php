<?php // src/Service/PanierService.php
namespace App\Service;

use Symfony\Component\HttpFoundation\RequestStack;
use App\Repository\ProduitRepository;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Commande;
use App\Entity\LigneCommande;
use App\Entity\Usager;

// Service pour manipuler le panier et le stocker en session
class PanierService
{
    private $session; // Le service session
    private $boutique; // Le service boutique
    private $panier; // Tableau associatif, la clé est un idProduit, la valeur une quantité
    // $this->panier[$idProduit] = quantité du produit $idProduit
    private $entityManager;

    const PANIER_SESSION = 'panier'; // Nom de la var. de session pour persister $this->panier

    // Constructeur du service

    public function __construct(RequestStack $requestStack, ProduitRepository $produitRepository, EntityManagerInterface $entityManager)
    {
        // Récupération des services session et BoutiqueService
        $this->produitRepository = $produitRepository;
        $this->session = $requestStack->getSession();
        // Récupération du panier en session s'il existe, initialisation à tableau vide sinon
        $this->panier = $this->session->get(self::PANIER_SESSION, []);

        $this->entityManager = $entityManager;

    }

    // Ajouter au panier le produit $idProduit en quantite $quantite
    public function ajouterProduit(int $idProduit, int $quantite = 1): void
    {
        if (isset($this->panier[$idProduit])) { //existe ID produit ?
            $this->panier[$idProduit] += $quantite; // si oui ajoute quantité
        } else { //sinon création poduit => quantité
            $this->panier[$idProduit] = $quantite;
        }
        $this->session->set(self::PANIER_SESSION, $this->panier); //maj panier
    }

    // Enlever du panier le produit $idProduit en quantite $quantite
    public function enleverProduit(int $idProduit, int $quantite = 1): void
    {
        if (isset($this->panier[$idProduit])) { //existe ID produit ?
            $this->panier[$idProduit] -= $quantite; // si oui enlève quantité
            if ($this->panier[$idProduit] <= 0) { // si en dessous de zéro ou égale on met supprime l'article
                unset($this->panier[$idProduit]);
            }
        }
        $this->session->set(self::PANIER_SESSION, $this->panier); //maj panier
    }

    // Supprimer le produit $idProduit du panier
    public function supprimerProduit(int $idProduit): void
    {
        unset($this->panier[$idProduit]); // on supprime complétement le produit.
        $this->session->set(self::PANIER_SESSION, $this->panier); //maj panier
    }

    // Renvoyer le montant total du panier
    public function getTotal(): float
    {
        $total = 0;
        foreach ($this->panier as $idProduit => $quantite) {
            $produit = $this->produitRepository->find($idProduit);
            if (!$produit) continue;
            $total += ($produit->getPrix() ?? 0.0) * $quantite;
        }
        return $total;
    }

    // Renvoyer le nombre de produits dans le panier
    public function getNombreProduits(): int
    {
        $nombre = 0;
        foreach ($this->panier as $quantite) {
            $nombre += $quantite;
        }
        return $nombre;
    }

    // Vider complètement le panier
    public function vider(): void
    {
        $this->panier = [];
        $this->session->set(self::PANIER_SESSION, $this->panier); //maj panier
    }

    // Renvoyer le contenu du panier (dans le but de l'afficher dans un template)
    // => un tableau d'éléments [ "produit" => un objet produit, "quantite" => sa quantite ]
    public function getContenu(): array
    {
        $array = [];
        foreach ($this->panier as $idPproduit => $quantite) {
            $produit = $this->produitRepository->find($idPproduit);

            if (!$produit) continue;

            $tableauProduit = [
                "produit" => $produit,
                "quantite" => $quantite,
            ];
            $array [] = $tableauProduit;
        }
        return $array;
    }

    public function panierToCommande(Usager $usager): ?Commande
    {
        // si panier vide
        if (empty($this->panier)) {
            return null;
        }
        // création de la commande
        $commande = new Commande();
        $commande->setUsager($usager);
        $commande->setDateCreation(new \DateTimeImmutable());
        $commande->setValidation(false);

        $this->entityManager->persist($commande);

        // parcours du panier
        foreach ($this->panier as $idProduit => $quantite) {

            $produit = $this->produitRepository->find($idProduit);

            if (!$produit) {
                continue;
            }

            // création ligne de commande
            $ligne = new LigneCommande();
            $ligne->setCommande($commande);
            $ligne->setProduit($produit);
            $ligne->setQuantite($quantite);
            $ligne->setPrix((float)($produit->getPrix() ?? 0.0));

            $this->entityManager->persist($ligne);
        }

        // sauvegarde en base
        $this->entityManager->flush();

        // vider le panier
        $this->vider();

        // retourner la commande créée
        return $commande;
    }
}
