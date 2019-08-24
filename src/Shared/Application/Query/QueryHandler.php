<?php

namespace Appto\Shared\Application\Query;

interface QueryHandler
{
    public function __invoke(Query $query): void;
}
