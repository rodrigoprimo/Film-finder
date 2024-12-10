<?php

namespace App\Repository;

use App\Dto\FilterDto;
use App\Entity\Product;
use App\Model\FilterModel;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;

/**
 * @extends ServiceEntityRepository<Product>
 *
 * @method Product|null find($id, $lockMode = null, $lockVersion = null)
 * @method Product|null findOneBy(array $criteria, array $orderBy = null)
 * @method Product[]    findAll()
 * @method Product[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ProductRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Product::class);
    }

    public function save(Product $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Product $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    /**
     * @param  FilterModel $filter
     * @return Collection
     */
    // TODO : Replace with ElasticSearch Integration
    public function findWithFilters(FilterModel $filter): Collection
    {
        $query = $this->createQueryBuilder('p')
            ->select('p', 'pr')
            ->leftjoin('p.prices', 'pr');

        if (!empty($filter->q)) {
            $query->andWhere("p.name LIKE '%$filter->q%'");
        }

        if ($filter->isAvailable !== null) {
            $query->andWhere("pr.isAvailable = '$filter->isAvailable'");
        }

        if (!empty($filter->sensibility)) {
            $query->andWhere("p.iso = '$filter->sensibility'");
        }

        if (!empty($filter->format)) {
            $query->andWhere("pr.format = '$filter->format'");
        }

        if (!empty($filter->brand)) {
            $query->andwhere("p.brand = '$filter->brand'");
        }

        if (!empty($filter->poses)) {
            $query->andwhere("p.poses = '$filter->poses'");
        }

       // if ($filter->hasSeller) {
         //   $query->expr('pr.seller LIKE "[0-9]*"');
       // }

        if (!empty($filter->sort)) {
            $query->orderBy("p.$filter->sort", $filter->direction);
        }

      // dd($query->getQuery()->getSql());

        return new ArrayCollection($query->getQuery()->getResult());
    }

    //    /**
    //     * @return dto[] Returns an array of Product objects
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

    //    public function findOneBySomeField($value): ?Product
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
