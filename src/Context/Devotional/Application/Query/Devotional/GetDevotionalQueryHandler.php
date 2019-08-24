<?php

namespace Appto\Devotional\Application\Query\Devotional;

use Appto\Devotional\View\Devotional\DevotionalView;
use Appto\Devotional\View\Devotional\DevotionalViewRepository;
use Appto\Shared\Application\Query\AbstractQueryHandler;
use Appto\Shared\Application\Query\Query;
use Appto\Shared\Application\Query\QueryView;

class GetDevotionalQueryHandler extends AbstractQueryHandler
{
    private $repository;

    public function __construct(DevotionalViewRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * @param GetDevotionalQuery $query
     * @return QueryView|DevotionalView
     */
    public function handle(Query $query): QueryView
    {
        return $this->repository->get($query->devotionalId());
    }
}
