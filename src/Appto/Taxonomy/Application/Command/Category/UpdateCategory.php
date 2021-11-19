<?php

declare(strict_types=1);

namespace Appto\Taxonomy\Application\Command\Category;

use Appto\Common\Application\Command\CommandHandler;
use Appto\Common\Domain\Number\NaturalNumber;
use Appto\Taxonomy\Domain\Category\Title;
use Appto\Taxonomy\Domain\Category\CategoryRepository;
use Appto\Taxonomy\Domain\Category\UniqueCategoryValidator;

class UpdateCategory implements CommandHandler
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
        $category = $this->categoryRepository->get($command->id());

        $newTitle = new Title($command->title());
        if (!$category->title()->equals($newTitle)) {
            $category->changeTitle($newTitle);
            $this->uniqueCategoryValidator->validate($category);
        }
        $category->changeDescription($command->description());
        $category->changePosition(new NaturalNumber($command->position()));

        $this->categoryRepository->save($category);
    }
}
