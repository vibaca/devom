<?php

namespace Appto\Taxonomy\Application\Command\Category;

use Appto\Common\Application\Command\CommandHandler;
use Appto\Common\Domain\Number\NaturalNumber;
use Appto\Taxonomy\Domain\Category\Category;
use Appto\Taxonomy\Domain\Category\CategoryId;
use Appto\Taxonomy\Domain\Category\Title;
use Appto\Taxonomy\Domain\Category\CategoryRepository;

class CreateCategoryCommandHandler implements CommandHandler
{
    private $categoryRepository;

    public function __construct(CategoryRepository $categoryRepository)
    {
        $this->categoryRepository = $categoryRepository;
    }

    public function __invoke(CreateCategoryCommand $command) : void
    {
        $this->categoryRepository->save(
            new Category(
             new CategoryId($command->categoryId()),
             new Title($command->title()),
             $command->description(),
             new NaturalNumber($command->position())
            )
        );
    }
}
