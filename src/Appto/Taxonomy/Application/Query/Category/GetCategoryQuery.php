<?php

namespace Appto\Taxonomy\Application\Query\Category;

use Appto\Shared\Application\Query\Query;

class GetCategoryQuery implements Query
{
    private $categoryId;

    public function __construct(string $categoryId)
    {
        $this->categoryId = $categoryId;
    }

    public function categoryId() : string
    {
        return $this->categoryId;
    }
}