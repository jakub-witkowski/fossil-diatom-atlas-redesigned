<?php

namespace App\Repository;

use App\Entity\Taxon;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Taxon>
 */
class TaxonRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Taxon::class);
    }

    public function howManyDiatomTaxa(): int
    {
        $qb = $this->createQueryBuilder('taxon')
            ->select('COUNT (DISTINCT taxon.displayedName)')
            ->andWhere('taxon.microfossilGroup = :val')
            ->setParameter('val', 'diatom');

        return (int) $qb->getQuery()->getSingleScalarResult();
    }

    public function howManySilicoflagellateTaxa(): int
    {
        $qb = $this->createQueryBuilder('taxon')
            ->select('COUNT (DISTINCT taxon.displayedName)')
            ->andWhere('taxon.microfossilGroup = :val')
            ->setParameter('val', 'silicoflagellate');

        return (int) $qb->getQuery()->getSingleScalarResult();
    }

    public function howManyEbridianTaxa(): int
    {
        $qb = $this->createQueryBuilder('taxon')
            ->select('COUNT (DISTINCT taxon.displayedName)')
            ->andWhere('taxon.microfossilGroup = :val')
            ->setParameter('val', 'ebridian');

        return (int) $qb->getQuery()->getSingleScalarResult();
    }

    //    /**
    //     * @return Taxon[] Returns an array of Taxon objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('t')
    //            ->andWhere('t.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('t.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Taxon
    //    {
    //        return $this->createQueryBuilder('t')
    //            ->andWhere('t.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
