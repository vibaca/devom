<?php

namespace Appto\Taxonomy\Domain\Category;

interface CategoryRepository
{
    public function save(Category $category): void;
    public function find(string $categoryId): ?Category;

    /**
     * @return Category[]
     */
    public function all(): array;
    public function get(string $categoryId): Category;
//    public function get(string $categoryId): Category;
//    public function subCategories(string $categoryId): void;
//    public function root(): Collection;
}
