<?php

namespace App\Repository;

use App\Entity\Adherent;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Adherent>
 */
class AdherentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Adherent::class);
    }

    /**
     * Recherche par nom/prénom et filtre par type d'abonnement.
     *
     * @return Adherent[]
     */
    public function search(?string $q, ?string $type): array
    {
        $qb = $this->createQueryBuilder('a')
            ->leftJoin('a.abonnement', 'ab')->addSelect('ab')
            ->orderBy('a.nom', 'ASC')
            ->addOrderBy('a.prenom', 'ASC');

        if ($q) {
            $qb->andWhere('a.nom LIKE :q OR a.prenom LIKE :q')
               ->setParameter('q', '%'.$q.'%');
        }
        if ($type) {
            $qb->andWhere('ab.type = :type')->setParameter('type', $type);
        }

        return $qb->getQuery()->getResult();
    }

    /**
     * Tous les adhérents avec leur formule (la date de fin est calculée en PHP :
     * début + durée de la formule), utilisé par le tableau de bord.
     *
     * @return Adherent[]
     */
    public function findAllWithAbonnement(): array
    {
        return $this->createQueryBuilder('a')
            ->leftJoin('a.abonnement', 'ab')->addSelect('ab')
            ->getQuery()->getResult();
    }
}
