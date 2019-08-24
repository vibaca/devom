<?php

namespace Appto\Shared\Application\Query;

abstract class AbstractQueryHandler implements QueryHandler
{
    public function __invoke(Query $query) : void
    {
        $this->handle($query);
    }

    public abstract function handle(Query $query) : QueryView;
}
