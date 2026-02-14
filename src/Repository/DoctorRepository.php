<?php

namespace App\Repository;

use App\Entity\Doctor;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Doctor>
 */
class DoctorRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Doctor::class);
    }


    public function findDisponiblesSansRendezVous(): array
    {
        return $this->createQueryBuilder('m')
            ->leftJoin('m.rendezVous', 'r')
            ->where('m.isGeneralist = true')
            ->andWhere('r.id IS NULL')
            ->getQuery()
            ->getResult();
    }
}
