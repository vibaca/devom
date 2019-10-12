<?php

namespace Appto\Taxonomy\Application\Command\Category;

use Appto\Shared\Application\Command\AbstractCommandHandler;
use Appto\Shared\Application\Command\Command;
use Appto\Shared\Domain\Number\NaturalNumber;
use Appto\Taxonomy\Domain\Category\Category;
use Appto\Taxonomy\Domain\Category\CategoryId;
use Appto\Taxonomy\Domain\Category\CategoryRepository;

class CreateCategoryCommandHandler extends AbstractCommandHandler
{
    private $categoryRepository;

    public function __construct(CategoryRepository $categoryRepository)
    {
        $this->categoryRepository = $categoryRepository;
    }

    /**
     * @param CreateCategoryCommand $command
     */
    public function handle(Command $command) : void
    {
        $this->categoryRepository->save(
            new Category(
             new CategoryId($command->categoryId()),
             $command->title(),
             $command->description(),
             new NaturalNumber($command->position())
            )
        );
    }
}
