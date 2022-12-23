<?php

namespace App\Repository;

use App\Dto\FilterDto;
use App\Dto\ProductDto;
use App\Entity\Product;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use PhpParser\ErrorHandler\Collecting;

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
     * @param  FilterDto $dto
     * @return Collection
     */
    public function findWithFilters(FilterDto $dto): Collection
    {
        $query = $this->createQueryBuilder('p')
            ->select('p', 's', 'pr')
            ->leftjoin('p.seller', 's')
            ->leftjoin('p.prices', 'pr');

        if (!empty($dto->q)) {
            $query->andWhere("p.name LIKE '%$dto->q%'");
        }

        if ($dto->isAvailable !== null) {
            $query->andWhere("pr.isAvailable = '$dto->isAvailable'");
        }

        if (!empty($dto->sensibility)) {
            $query->andWhere("p.sensibility = '$dto->sensibility'");
        }

        if (!empty($dto->format)) {
            $query->andWhere("p.format = '$dto->format'");
        }

        if (!empty($dto->brand)) {
            $query->andwhere("p.brand = '$dto->brand'");
        }

        if (!empty($dto->reference)) {
            $reference = trim($dto->reference);
            $query->andwhere("p.reference = :reference");
            $query->setParameter('reference', $reference);
        }

        if (!empty($dto->poses)) {
            $query->andwhere("p.poses = '$dto->poses'");
        }

        if (!empty($dto->sort)) {
            $query->orderBy("p.$dto->sort", $dto->direction);
        }


        return new ArrayCollection($query->getQuery()->getResult());
    }

    /**
     * @param  ProductDto      $dto
     * @return Collection|null
     */
    public function findByReference(ProductDto $dto): ?Collection
    {
        $query = $this->createQueryBuilder('p')
            ->leftjoin('p.seller', 's')
            ->andWhere('p.reference LIKE :reference')
            ->setParameter('reference', trim($dto->getReference()))
            ->andWhere('p.brand = :brand')
            ->setParameter('brand', trim($dto->getBrand()))
            ->andWhere('p.format = :format')
            ->setParameter('format', trim($dto->getFormat()))
            ->andWhere('p.poses = :poses')
            ->setParameter('poses', trim($dto->getPoses()))
            ->andWhere('p.sensibility = :sensibility')
            ->setParameter('sensibility', trim($dto->getSensibility()))
            ->andWhere('s.name != :seller')
            ->setParameter('seller', $dto->getSeller());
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
