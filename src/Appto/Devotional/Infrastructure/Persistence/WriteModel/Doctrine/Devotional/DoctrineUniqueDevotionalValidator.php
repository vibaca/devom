<?php

declare(strict_types=1);

namespace Appto\Devotional\Infrastructure\Persistence\WriteModel\Doctrine\Devotional;

use Appto\Devotional\Domain\Devotional\Devotional;
use Appto\Devotional\Domain\Devotional\DevotionalAlreadyExistsException;
use Appto\Devotional\Domain\Devotional\UniqueDevotionalValidator;
use Appto\Devotional\Infrastructure\Persistence\WriteModel\Doctrine\Devotional\Entity\DevotionalEntityRepository;

class DoctrineUniqueDevotionalValidator implements UniqueDevotionalValidator
{
    private $repository;

    public function __construct(DevotionalEntityRepository $doctrineRepository)
    {
        $this->repository = $doctrineRepository;
    }

    public function validate(Devotional $devotional): void
    {
        $qb = $this->repository->createQueryBuilder('d');
        if ($this->repository->isNew($devotional)) {
            $qb->where('d.id.value = :devotionalId')
                    ->orWhere(
                        $qb->expr()->andX(
                            $qb->expr()->eq('d.title.value', ':title'),
                            $qb->expr()->eq('d.authorId.value', ':authorId')
                        )
                    );
        } else {
            $qb->where('d.id.value != :devotionalId')
                ->andWhere(
                    $qb->expr()->andX(
                        $qb->expr()->eq('d.title.value', ':title'),
                        $qb->expr()->eq('d.authorId.value', ':authorId')
                    )
                );
        }
        $qb
            ->setParameter('devotionalId', $devotional->id()->toString())
            ->setParameter('title', $devotional->title()->toString())
            ->setParameter('authorId', $devotional->authorId()->toString())
        ;

        $query = $qb->getQuery();
        /** @var Devotional $find */
        $find = $query->getOneOrNullResult();
        if ($find != null) {
            throw new DevotionalAlreadyExistsException(
                $find->id()->equals($devotional->id())
                    ? $devotional->id()->toString()
                    : $devotional->title()->toString()
            );
        }
    }
}
