<?php

namespace Appto\Devotional\Infrastructure\Persistence\WriteModel\Doctrine\Devotional;

use Appto\Devotional\Domain\Devotional\Devotional;
use Appto\Devotional\Domain\Devotional\DevotionalRepository;
use Appto\Devotional\Infrastructure\Persistence\WriteModel\Doctrine\Devotional\Entity\DoctrineDevotionalEntityRepository;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class DoctrineDevotionalRepository implements DevotionalRepository
{
    private $repository;

    public function __construct(DoctrineDevotionalEntityRepository $doctrineRepository)
    {
        $this->repository = $doctrineRepository;
    }

    public function find(string $devotionalId) : ?Devotional
    {
        /** @var null|Devotional $devotional */
        $devotional = $this->repository->find($devotionalId);
        return $devotional;
    }

    public function get(string $devotionalId) : Devotional
    {
        $object = $this->find($devotionalId);
        if (is_null($object)){
            throw new NotFoundHttpException();
        }

        return $object;
    }

    public function save(Devotional $devotional) : void
    {
        $this->repository->save($devotional);
    }

    public function remove(Devotional $devotional) : void
    {
        $this->repository->remove($devotional);
    }
}