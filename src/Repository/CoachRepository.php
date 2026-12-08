<?php

namespace App\Repository;

use App\Entity\Coach;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Coach>
 */
class CoachRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Coach::class);
    }

    /** @return Coach[] */
    public function search(?string $q): array
    {
        $qb = $this->createQueryBuilder('c')->orderBy('c.nom', 'ASC');
        if ($q) {
            $qb->andWhere('c.nom LIKE :q OR c.prenom LIKE :q OR c.specialite LIKE :q')
               ->setParameter('q', '%'.$q.'%');
        }

        return $qb->getQuery()->getResult();
    }
}
