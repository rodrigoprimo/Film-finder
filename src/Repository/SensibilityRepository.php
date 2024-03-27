<?php

namespace App\Repository;

use App\Entity\Sensibility;
use App\Enum\SensibilityEnum;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Sensibility>
 *
 * @method Sensibility|null find($id, $lockMode = null, $lockVersion = null)
 * @method Sensibility|null findOneBy(array $criteria, array $orderBy = null)
 * @method Sensibility[]    findAll()
 * @method Sensibility[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class SensibilityRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Sensibility::class);
    }

    public function save(Sensibility $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);
        
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function importAll()
    {
        $sensibilities = SensibilityEnum::getAllChoices();
        foreach ($sensibilities as $iso) {
            $sensibility = new Sensibility();
            $sensibility->setSensibility($iso);
            $this->save($sensibility);
        }

        $this->getEntityManager()->flush();
    }

    //    /**
    //     * @return Sensibility[] Returns an array of Sensibility objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('s')
    //            ->andWhere('s.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('s.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Sensibility
    //    {
    //        return $this->createQueryBuilder('s')
    //            ->andWhere('s.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
