<?php

namespace Appto\Taxonomy\Infrastructure\Persistence\Doctrine\Category;

use Appto\Taxonomy\Domain\Category\Category;
use Appto\Taxonomy\Infrastructure\Persistence\Doctrine\Category\Entity\DoctrineCategoryEntityRepository;
use Appto\Taxonomy\View\Category\CategoryView;
use Appto\Taxonomy\View\Category\CategoryViewAssembler;
use Appto\Taxonomy\View\Category\CategoryViewRepository;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class DoctrineCategoryViewRepository implements CategoryViewRepository
{
    private $repository;
    private $categoryViewAssembler;

    public function __construct(
        DoctrineCategoryEntityRepository $doctrineRepository,
        CategoryViewAssembler $categoryViewAssembler
    ) {
        $this->repository = $doctrineRepository;
        $this->categoryViewAssembler = $categoryViewAssembler;
    }

    public function get(string $categoryId) : CategoryView
    {
        $category = $this->repository->find($categoryId);
        if (is_null($category)){
            throw new NotFoundHttpException();
        }

        return $this->categoryViewAssembler->assemble($category);
    }

    public function all() : array
    {
        //WIP custom query with all required view fields
        $categories = $this->repository->findAll();

        return array_map(
            function (Category $category) {
                return $this->categoryViewAssembler->assemble($category);
            },
            $categories
        );
    }
}
