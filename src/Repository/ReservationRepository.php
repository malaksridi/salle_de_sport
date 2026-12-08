<?php

namespace App\Repository;

use App\Entity\Reservation;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Reservation>
 */
class ReservationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Reservation::class);
    }

    /** @return Reservation[] */
    public function findAllWithRelations(): array
    {
        return $this->createQueryBuilder('r')
            ->join('r.adherent', 'a')->addSelect('a')
            ->join('r.seance', 's')->addSelect('s')
            ->orderBy('s.dateHeure', 'DESC')
            ->getQuery()->getResult();
    }
}
