<?php

namespace Appto\Devotional\Infrastructure\Persistence\ReadModel\Doctrine\Devotional;

use Appto\Devotional\Domain\Devotional\Devotional;
use Appto\Devotional\Infrastructure\Persistence\WriteModel\Doctrine\Devotional\Entity\DoctrineDevotionalEntityRepository;
use Appto\Devotional\View\Devotional\DevotionalView;
use Appto\Devotional\View\Devotional\DevotionalViewAssembler;
use Appto\Devotional\View\Devotional\DevotionalViewRepository;
use Appto\Devotional\View\Devotional\PaginatedDevotionalView;
use Appto\Shared\View\PageLimit;

class DoctrineDevotionalViewRepository implements DevotionalViewRepository
{
    private $repository;
    private $devotionalViewAssembler;


    public function __construct(
        DoctrineDevotionalEntityRepository $doctrineRepository,
        DevotionalViewAssembler $devotionalViewAssembler
    ) {
        $this->repository = $doctrineRepository;
        $this->devotionalViewAssembler = $devotionalViewAssembler;
    }

    public function get(string $devotionalId) : DevotionalView
    {
        return $this->devotionalViewAssembler->assemble($this->repository->findOne($devotionalId));
    }


    public function all() : array
    {
        //WIP custom query with all required view fields
        $devotionals = $this->repository->findAll();

        return array_map(
            function (Devotional $devotional) {
                return $this->devotionalViewAssembler->assemble($devotional);
            },
            $devotionals
        );
    }
}
