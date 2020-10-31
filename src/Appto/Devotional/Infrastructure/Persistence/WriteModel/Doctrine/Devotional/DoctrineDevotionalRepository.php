<?php

namespace Appto\Devotional\Infrastructure\Persistence\WriteModel\Doctrine\Devotional;

use Appto\Common\Domain\EventHandling\EventBus;
use Appto\Common\Domain\EventSource\AggregateFactory\AggregateFactory;
use Appto\Common\Domain\EventSource\EventSourcingRepository;
use Appto\Common\Domain\EventStore\EventStore;
use Appto\Devotional\Domain\Devotional\Devotional;
use Appto\Devotional\Domain\Devotional\DevotionalRepository;
use Appto\Devotional\Infrastructure\Persistence\WriteModel\Doctrine\Devotional\Entity\DoctrineDevotionalEntityRepository;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class DoctrineDevotionalRepository extends EventSourcingRepository implements DevotionalRepository
{
    private $repository;

    public function __construct(
        EventStore $eventStore,
        EventBus $eventBus,
        AggregateFactory $aggregateFactory,
        array $eventStreamDecorators = [],
        DoctrineDevotionalEntityRepository $doctrineRepository
    ) {
        $this->repository = $doctrineRepository;
        parent::__construct(
            $eventStore,
            $eventBus,
            Devotional::class,
            $aggregateFactory,
            $eventStreamDecorators
        );
    }

    public function find(string $devotionalId): ?Devotional {
        /** @var null|Devotional $devotional */
        $devotional = $this->repository->find($devotionalId);
        return $devotional;
    }

    public function get(string $devotionalId): Devotional {
        $object = $this->find($devotionalId);
        if (is_null($object)) {
            throw new NotFoundHttpException();
        }

        return $object;
    }

    public function save(Devotional $devotional): void {
        $this->store($devotional);
        $this->repository->save($devotional);
    }

    public function remove(Devotional $devotional): void {
        $this->repository->remove($devotional);
    }
}