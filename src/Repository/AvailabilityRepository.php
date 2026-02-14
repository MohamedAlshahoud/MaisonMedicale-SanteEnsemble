<?php

namespace App\Repository;

use App\Entity\Availability;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Availability>
 */
class AvailabilityRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Availability::class);
    }


    public function findAvailabilityByDoctor($doctor)
    {
        $qb = $this->createQueryBuilder('d')
            ->where('d.doctor = :doctor')
            ->andWhere('d.start >= :now')
            ->andWhere('d.isfree = true') // filtrer les créneaux libres
            ->setParameter('doctor', $doctor)
            ->setParameter('now', new \DateTime())
            ->orderBy('d.start', 'ASC');

        return $qb->getQuery()->getResult();
    }
}
