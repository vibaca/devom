<?php

namespace Appto\Taxonomy\Domain\Category;

use Doctrine\Common\Collections\Collection;

interface CategoryRepository
{
    public function save(Category $category): void;
    public function find(string $categoryId): ?Category;
//    public function get(string $categoryId): Category;
//    public function subCategories(string $categoryId): void;
//    public function root(): Collection;
}
