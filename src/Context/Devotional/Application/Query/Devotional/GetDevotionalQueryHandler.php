<?php

namespace Appto\Devotional\Application\Query\Devotional;

use Appto\Devotional\View\Devotional\DevotionalView;
use Appto\Devotional\View\Devotional\DevotionalViewRepository;
use Appto\Shared\Application\AbstractQueryHandler;
use Appto\Shared\Application\Query;
use Appto\Shared\Application\QueryView;

class GetDevotionalQueryHandlerHandler extends AbstractQueryHandler
{
    private $repository;

    public function __construct(DevotionalViewRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * @param Query|GetDevotionalQuery $query
     * @return QueryView|DevotionalView
     */
    public function handle(Query $query): QueryView
    {
        return $this->repository->get($query->devotionalId());
    }
}
