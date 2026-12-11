<?php

namespace App\Repository;

use App\Entity\Livre;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Knp\Component\Pager\Pagination\PaginationInterface;
use Knp\Component\Pager\PaginatorInterface;

/**
 * @extends ServiceEntityRepository<Livre>
 */
class LivreRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry, private PaginatorInterface $paginator)
    {
        parent::__construct($registry, Livre::class);
    }

    public function paginatelivres(int $page, ?int $userId): PaginationInterface
    {
        $builder = $this->createQueryBuilder('l')->leftJoin('l.category', 'c')->select('l', 'c');

        if($userId) {
            $builder = $builder->andWhere('l.user = :user')
                ->setParameter('user', $userId);
        }

        return $this->paginator->paginate(
            $builder,
            $page,
            5,
            options: [
                'distinct' => true,
                'sortFieldAllowList' => ['l.id', 'l.title']
            ],
        );

        // return $this->paginator->paginate(
        //     $this->createQueryBuilder('l')->leftJoin('l.category', 'c'),
        //     $page,
        //     4,
        //     options: [
        //         'distinct' => true,
        //         'sortFieldAllowList' => ['l.id', 'l.title']
        //     ],
        // );
    }

    public function findRelatedBooksAndCategory(): array
    {
        return $this->createQueryBuilder('l')
        ->leftJoin('l.category', 'c')
        ->addSelect('c')
        ->getQuery()
        ->getResult();
    }

    // Rechercher tous les livres dont le titre contient un mot ou une partie du mot
    public function finByTitle(string $title): array
    {
        $title = trim($title);

        $qb = $this->createQueryBuilder('l');

        $qb->andWhere('LOWER(l.title) LIKE LOWER(:title)')
            ->setParameter('title', "%$title%")
            ->orderBy('l.publicationYear', 'DESC');
        return $qb->getQuery()->getResult();

    }

    // Rechercher les livres d'un auteur
    public function findByAuthor(string $auteur): array
    {
        return $this->createQueryBuilder('l')
            ->andWhere('l.author = :auteur')
            ->setParameter('auteur', $auteur)
            ->orderBy('l.id', 'DESC')
            ->getQuery()
            ->getResult();
    }



}









































//    /**
//     * @return Livre[] Returns an array of Livre objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('l')
//            ->andWhere('l.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('l.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Livre
//    {
//        return $this->createQueryBuilder('l')
//            ->andWhere('l.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }

