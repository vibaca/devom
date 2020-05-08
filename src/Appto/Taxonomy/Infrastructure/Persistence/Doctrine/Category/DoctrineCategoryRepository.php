<?php

namespace Appto\Taxonomy\Infrastructure\Persistence\Doctrine\Category;

use Appto\Taxonomy\Domain\Category\Category;
use Appto\Taxonomy\Domain\Category\CategoryRepository;
use Appto\Taxonomy\Infrastructure\Persistence\Doctrine\Category\Entity\DoctrineCategoryEntityRepository;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class DoctrineCategoryRepository implements CategoryRepository
{
    private $entityRepository;

    public function __construct(DoctrineCategoryEntityRepository $entityRepository)
    {
        $this->entityRepository  = $entityRepository;
    }

    public function find(string $categoryId) : ?Category
    {
        /** @var null|Category $category */
        $category = $this->entityRepository->find($categoryId);
        return $category;
    }

    public function save(Category $category) : void
    {
        $this->entityRepository->save($category);
    }

    /**
     * @return Category[] array
     */
    public function all() : array
    {
        $categories = $this->entityRepository->findAll();
        return $categories;
    }

    public function get(string $categoryId) : Category
    {
        $category = $this->find($categoryId);
        if (is_null($category)){
            throw new NotFoundHttpException();
        }

        return $category;
    }
}
