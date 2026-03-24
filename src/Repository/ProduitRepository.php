<?php

namespace App\Repository;

use App\Entity\Produit;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Produit>
 */
class ProduitRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Produit::class);
    }

    /**
     * @return Produit[] Returns an array of Produit objects
     */
    public function findByLibelleOrTexte(string $recherche): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.libelle LIKE :r')
            ->orWhere('p.texte LIKE :r')
            ->setParameter('r', '%' . $recherche . '%')
            ->getQuery()
            ->getResult();
    }
}
