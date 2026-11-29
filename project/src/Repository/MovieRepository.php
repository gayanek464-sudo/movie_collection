<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Movie;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Movie>
 */
class MovieRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Movie::class);
    }

    public function findByFilters(
        string $search,
        string $genre,
        string $sort
    ): array {
        $qb = $this->createQueryBuilder('m');

        if ($search !== '') {
            $qb->andWhere('m.title LIKE :search')
                ->setParameter('search', '%' . $search . '%');
        }

        if ($genre !== '') {
            $qb->andWhere('m.genre = :genre')
                ->setParameter('genre', $genre);
        }

        switch ($sort) {
            case 'rating':
                $qb->orderBy('m.rating', 'DESC');
                break;

            case 'year':
                $qb->orderBy('m.releaseYear', 'DESC');
                break;

            case 'year_oldest':
                $qb->orderBy('m.releaseYear', 'ASC');
                break;

            default:
                $qb->orderBy('m.id', 'DESC');
        }

        return $qb->getQuery()->getResult();
    }

    public function findAllGenres(): array
    {
        return $this->createQueryBuilder('m')
            ->select('DISTINCT m.genre')
            ->orderBy('m.genre', 'ASC')
            ->getQuery()
            ->getSingleColumnResult();
    }
}
