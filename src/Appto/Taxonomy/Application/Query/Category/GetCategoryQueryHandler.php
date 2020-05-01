<?php


namespace Appto\Taxonomy\Application\Query\Category;

use Appto\Shared\Application\Query\AbstractQueryHandler;
use Appto\Shared\Application\Query\Query;
use Appto\Shared\Application\Query\QueryView;
use Appto\Taxonomy\View\CategoryView;
use Appto\Taxonomy\View\CategoryViewRepository;

class GetCategoryQueryHandler extends AbstractQueryHandler
{
    private $repository;

    public function __construct(CategoryViewRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * @param GetCategoryQuery $query
     * @return QueryView|CategoryView
     */
    public function handle(Query $query): QueryView
    {
        return $this->repository->get($query->categoryId());
    }

}