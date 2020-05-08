<?php

namespace Appto\Devotional\Application\Query\Devotional;

use Appto\Devotional\View\Devotional\DevotionalView;
use Appto\Devotional\View\Devotional\DevotionalViewRepository;
use Appto\Shared\Application\Query\QueryHandler;

class GetDevotionalQueryHandler implements QueryHandler
{
    private $repository;

    public function __construct(DevotionalViewRepository $repository)
    {
        $this->repository = $repository;
    }

    public function __invoke(GetDevotionalQuery $query): DevotionalView
    {
        return $this->repository->get($query->devotionalId());
    }
}
