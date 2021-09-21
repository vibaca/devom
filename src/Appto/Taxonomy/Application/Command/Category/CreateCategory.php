<?php

declare(strict_types=1);

namespace Appto\Taxonomy\Application\Command\Category;

use Appto\Common\Application\Command\CommandHandler;
use Appto\Common\Domain\Number\NaturalNumber;
use Appto\Taxonomy\Domain\Category\Category;
use Appto\Taxonomy\Domain\Category\CategoryId;
use Appto\Taxonomy\Domain\Category\Title;
use Appto\Taxonomy\Domain\Category\CategoryRepository;
use Appto\Taxonomy\Domain\Category\UniqueCategoryValidator;

class CreateCategory implements CommandHandler
{
    private CategoryRepository $categoryRepository;
    private UniqueCategoryValidator $uniqueCategoryValidator;

    public function __construct(
        CategoryRepository $categoryRepository,
        UniqueCategoryValidator $uniqueValidator
    ) {
        $this->categoryRepository = $categoryRepository;
        $this->uniqueCategoryValidator = $uniqueValidator;
    }

    public function __invoke(CreateCategoryRequest $command): void
    {
        $category =  new Category(
            new CategoryId($command->id()),
            new Title($command->title()),
            $command->description(),
            new NaturalNumber($command->position())
        );
        $this->uniqueCategoryValidator->validate($category);
        $this->categoryRepository->save($category);
    }
}
