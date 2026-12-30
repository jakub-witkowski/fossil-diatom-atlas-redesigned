<?php

namespace App\Repository;

use App\Entity\Photo;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\ORM\QueryBuilder;

/**
 * @extends ServiceEntityRepository<Photo>
 */
class PhotoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Photo::class);
    }

    public function sortPhotosByTaxon(): QueryBuilder
    {
        $qb = $this->createQueryBuilder('photo')
                    ->andWhere('photo.isPublished = 1')
                    ->join('photo.taxon', 'taxon')
                    ->addOrderBy('taxon.displayedName');

        return $qb;
    }

    public function howManyDiatomPhotos(): int
    {
        $qb = $this->createQueryBuilder('photo')
            ->select('COUNT(photo.taxon)')
            ->join('photo.taxon', 'taxon')
            ->andWhere('taxon.microfossilGroup = :val')
            ->setParameter('val', 'diatom');

        return (int) $qb->getQuery()->getSingleScalarResult();
    }

    public function howManyOtherSilicofossilPhotos(): int
    {
        $qbEbridians = $this->createQueryBuilder('photo')
            ->select('COUNT(photo.taxon)')
            ->join('photo.taxon', 'taxon')
            ->andWhere('taxon.microfossilGroup = :val')
            ->setParameter('val', 'ebridian')
            ->getQuery()
            ->getSingleScalarResult();

        $qbSilicoflagellates = $this->createQueryBuilder('photo')
            ->select('COUNT(photo.taxon)')
            ->join('photo.taxon', 'taxon')
            ->andWhere('taxon.microfossilGroup = :val')
            ->setParameter('val', 'silicoflagellate')
            ->getQuery()
            ->getSingleScalarResult();

        return (int) $qbEbridians + $qbSilicoflagellates;
    }

    public function sortPublishedPhotosByDate() : QueryBuilder
    {
        $qb = $this->createQueryBuilder('photo')
            ->andWhere('photo.isPublished = 1')
            ->addOrderBy('photo.id', 'DESC');

        return $qb;
    }

    public function findPhotosByGenus($genus)
    {
        return $this->createQueryBuilder('photo')
            ->andWhere('photo.isPublished = 1')
            ->join('photo.taxon', 'taxon')
            ->join('taxon.genus', 'genus')
            ->join('taxon.species', 'species')
            ->andWhere('genus.name = :searchTerm')
            ->setParameter('searchTerm', $genus)
            ->addOrderBy('species.name', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findPhotosByAge($relativeAgeId)
    {
        return $this->createQueryBuilder('photo')
            ->andWhere('photo.isPublished = 1')
            ->join('photo.taxon', 'taxon')
//            ->join('taxon.genus', 'genus')
//            ->join('taxon.species', 'species')
            ->join('photo.relativeAge', 'relativeAge')
            ->andWhere('relativeAge.id = :searchTerm')
            ->setParameter('searchTerm', $relativeAgeId)
//            ->addOrderBy('genus.name')
            ->addOrderBy('taxon.displayedName', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function sortDiatomPhotosByTaxon(): QueryBuilder
    {
        $qb = $this->createQueryBuilder('photo')
            ->andWhere('photo.isPublished = 1')
            ->join('photo.taxon', 'taxon')
            ->andWhere('taxon.microfossilGroup = :val')
            ->setParameter('val', 'diatom')
            ->addOrderBy('taxon.displayedName');

        return $qb;
    }

    public function sortSilicoflagellatePhotosByTaxon(): QueryBuilder
    {
        $qb = $this->createQueryBuilder('photo')
            ->andWhere('photo.isPublished = 1')
            ->join('photo.taxon', 'taxon')
            ->andWhere('taxon.microfossilGroup = :val')
            ->setParameter('val', 'silicoflagellate')
            ->addOrderBy('taxon.displayedName');

        return $qb;
    }

    public function sortEbridianPhotosByTaxon(): QueryBuilder
    {
        $qb = $this->createQueryBuilder('photo')
            ->andWhere('photo.isPublished = 1')
            ->join('photo.taxon', 'taxon')
            ->andWhere('taxon.microfossilGroup = :val')
            ->setParameter('val', 'ebridian')
            ->addOrderBy('taxon.displayedName');

        return $qb;
    }

//    /**
//     * @return Photo[] Returns an array of Photo objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('p')
//            ->andWhere('p.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('p.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Photo
//    {
//        return $this->createQueryBuilder('p')
//            ->andWhere('p.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
