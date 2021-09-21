<?php

declare(strict_types=1);

namespace Appto\Taxonomy\Domain\Category;

interface UniqueCategoryValidator
{
    public function validate(Category $category): void;
}
