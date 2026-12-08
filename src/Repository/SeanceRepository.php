<?php

namespace App\Repository;

use App\Entity\Seance;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Seance>
 */
class SeanceRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Seance::class);
    }

    /**
     * Recherche par titre / coach / salle, et par jour.
     *
     * @return Seance[]
     */
    public function search(?string $q, ?string $jour): array
    {
        $qb = $this->createQueryBuilder('s')
            ->leftJoin('s.coach', 'c')->addSelect('c')
            ->orderBy('s.dateHeure', 'ASC');

        if ($q) {
            $qb->andWhere('s.titre LIKE :q OR s.salle LIKE :q OR c.nom LIKE :q OR c.prenom LIKE :q')
               ->setParameter('q', '%'.$q.'%');
        }
        if ($jour && ($d = \DateTime::createFromFormat('Y-m-d', $jour))) {
            $debut = (clone $d)->setTime(0, 0);
            $fin = (clone $d)->setTime(23, 59, 59);
            $qb->andWhere('s.dateHeure BETWEEN :debut AND :fin')
               ->setParameter('debut', $debut)->setParameter('fin', $fin);
        }

        return $qb->getQuery()->getResult();
    }

    /** @return Seance[] */
    public function findProchaines(int $limit = 5): array
    {
        return $this->createQueryBuilder('s')
            ->leftJoin('s.coach', 'c')->addSelect('c')
            ->andWhere('s.dateHeure >= :now')->setParameter('now', new \DateTime())
            ->orderBy('s.dateHeure', 'ASC')
            ->setMaxResults($limit)
            ->getQuery()->getResult();
    }
}
