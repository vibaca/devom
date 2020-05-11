<?php


namespace Appto\Taxonomy\Application\Query\Category;

use Appto\Shared\Application\Query\QueryHandler;
use Appto\Taxonomy\View\Category\CategoryView;
use Appto\Taxonomy\View\Category\CategoryViewRepository;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class GetCategoryQueryHandler implements QueryHandler
{
    private $repository;

    public function __construct(CategoryViewRepository $repository)
    {
        $this->repository = $repository;
    }

    public function __invoke(GetCategoryQuery $query): CategoryView
    {
        try {
            return $this->repository->get($query->categoryId());
        }catch (\Exception $exception){

            throw new BadRequestHttpException();
        }
    }
}