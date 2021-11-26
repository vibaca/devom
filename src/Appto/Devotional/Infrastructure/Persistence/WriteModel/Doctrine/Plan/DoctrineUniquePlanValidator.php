<?php

declare(strict_types=1);

namespace Appto\Devotional\Infrastructure\Persistence\WriteModel\Doctrine\Plan;

use Appto\Devotional\Domain\Plan\PlanAlreadyExistsException;
use Appto\Devotional\Domain\Plan\UniquePlanValidator;
use Appto\Devotional\Domain\Plan\YearlyPlan;
use Appto\Devotional\Infrastructure\Persistence\WriteModel\Doctrine\Plan\Entity\YearlyPlanEntityRepository;

class DoctrineUniquePlanValidator implements UniquePlanValidator
{
    private $repository;

    public function __construct(YearlyPlanEntityRepository $doctrineRepository)
    {
        $this->repository = $doctrineRepository;
    }

    public function validate(YearlyPlan $plan): void
    {
        $qb = $this->repository->createQueryBuilder('p');

        if ($this->repository->isNew($plan)) {
            $qb->where('p.id.value = :planId')
                ->orWhere(
                    $qb->expr()->andX(
                        $qb->expr()->eq('p.title.value', ':title'),
                        $qb->expr()->eq('p.authorId.value', ':authorId')
                    )
                );
        } else {
            $qb->where('p.id.value != :planId')
                ->andWhere(
                    $qb->expr()->andX(
                        $qb->expr()->eq('p.title.value', ':title'),
                        $qb->expr()->eq('p.authorId.value', ':authorId')
                    )
                );
        }

        $qb
            ->setParameter('planId', $plan->id()->toString())
            ->setParameter('title', $plan->title()->toString())
            ->setParameter('authorId', $plan->authorId()->toString())
        ;

        $query = $qb->getQuery();
        /** @var YearlyPlan $find */
        $find = $query->getOneOrNullResult();
        if ($find != null) {
            throw new PlanAlreadyExistsException(
                $find->id()->equals($plan->id())
                    ? $plan->id()->toString()
                    : $plan->title()->toString()
            );
        }
    }
}
