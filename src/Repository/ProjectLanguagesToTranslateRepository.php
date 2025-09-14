<?php

namespace App\Repository;

use App\Entity\ProjectLanguagesToTranslate;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ProjectLanguagesToTranslate>
 *
 * @method ProjectLanguagesToTranslate|null find($id, $lockMode = null, $lockVersion = null)
 * @method ProjectLanguagesToTranslate|null findOneBy(array $criteria, array $orderBy = null)
 * @method ProjectLanguagesToTranslate[]    findAll()
 * @method ProjectLanguagesToTranslate[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ProjectLanguagesToTranslateRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ProjectLanguagesToTranslate::class);
    }

    public function save(ProjectLanguagesToTranslate $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(ProjectLanguagesToTranslate $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

//    /**
//     * @return ProjectLanguagesToTranslate[] Returns an array of ProjectLanguagesToTranslate objects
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

//    public function findOneBySomeField($value): ?ProjectLanguagesToTranslate
//    {
//        return $this->createQueryBuilder('p')
//            ->andWhere('p.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
