<?php

declare(strict_types=1);

namespace Appto\Taxonomy\Infrastructure\Persistence\Doctrine\Category;

use Appto\Taxonomy\Domain\Category\Category;
use Appto\Taxonomy\Domain\Category\CategoryAlreadyExistsException;
use Appto\Taxonomy\Domain\Category\UniqueCategoryValidator;
use Appto\Taxonomy\Infrastructure\Persistence\Doctrine\Category\Entity\CategoryEntityRepository;

class DoctrineUniqueCategoryValidator implements UniqueCategoryValidator
{
    private $repository;

    public function __construct(CategoryEntityRepository $doctrineRepository)
    {
        $this->repository = $doctrineRepository;
    }

    public function validate(Category $category): void
    {
        $qb = $this->repository->createQueryBuilder('c');

        if ($this->repository->isNew($category)) {
            $qb->where('c.id.value = :categoryId')
                ->orWhere('c.title.value = :title');
        } else {
            $qb->where('c.id.value != :categoryId')
                ->andWhere('c.title.value = :title');
        }
        $qb->setParameter('categoryId', $category->id()->toString())
            ->setParameter('title', $category->title()->toString());

        $query = $qb->getQuery();
        /** @var Category $find */
        $find = $query->getOneOrNullResult();
        if ($find != null) {
            throw new CategoryAlreadyExistsException(
                $find->id()->equals($category->id())
                    ? $category->id()->toString()
                    : $category->title()->toString()
            );
        }
    }
}
