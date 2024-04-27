<?php

namespace App\Repository;

use App\Entity\RawProduct;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<RawProduct>
 *
 * @method RawProduct|null find($id, $lockMode = null, $lockVersion = null)
 * @method RawProduct|null findOneBy(array $criteria, array $orderBy = null)
 * @method RawProduct[]    findAll()
 * @method RawProduct[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class RawProductRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, RawProduct::class);
    }

    public function save(RawProduct $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(RawProduct $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function findAllToArray(): array{
        return $this->createQueryBuilder('rp')
        ->getQuery()
        ->getArrayResult();
    }

//    /**
//     * @return RawProduct[] Returns an array of RawProduct objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('r')
//            ->andWhere('r.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('r.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?RawProduct
//    {
//        return $this->createQueryBuilder('r')
//            ->andWhere('r.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
