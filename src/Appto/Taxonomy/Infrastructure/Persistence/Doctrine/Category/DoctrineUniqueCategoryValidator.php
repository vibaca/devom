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
        $qb->where('c.id.value = :categoryId')
            ->orWhere(
                $qb->expr()->eq('c.title.value', ':title'),
            )
            ->setParameter('categoryId', $category->id()->toString())
            ->setParameter('title', $category->title()->toString())
        ;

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
