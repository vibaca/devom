<?php

namespace Appto\Devotional\Query\Devotional;

use Appto\Devotional\View\Devotional\DevotionalView;
use Appto\Devotional\View\Devotional\DevotionalViewRepository;

class GetDevotionalQueryHandler
{
    private $repository;

    public function __construct(DevotionalViewRepository $repository)
    {
        $this->repository = $repository;
    }

    public function handle(GetDevotionalQuery $query): DevotionalView
    {
        return $this->repository->get($query->devotionalId());
    }
}
