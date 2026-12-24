<?php

namespace App\Repository;

use App\Entity\Event;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class EventRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Event::class);
    }

    public function search(?string $query, ?int $categoryId, ?string $city): array
    {
        $qb = $this->createQueryBuilder('e')
            ->leftJoin('e.category', 'c')
            ->leftJoin('e.venue', 'v')
            ->andWhere('e.startsAt >= :now')
            ->setParameter('now', new \DateTimeImmutable())
            ->orderBy('e.startsAt', 'ASC');

        if ($query) {
            $qb->andWhere('e.title LIKE :query OR e.description LIKE :query')
               ->setParameter('query', '%' . $query . '%');
        }

        if ($categoryId) {
            $qb->andWhere('c.id = :categoryId')
               ->setParameter('categoryId', $categoryId);
        }

        if ($city) {
            $qb->andWhere('v.city = :city')
               ->setParameter('city', $city);
        }

        return $qb->getQuery()->getResult();
    }
}
