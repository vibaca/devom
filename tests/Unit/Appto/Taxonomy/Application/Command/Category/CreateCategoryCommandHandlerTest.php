<?php

namespace Test\Unit\Appto\Taxonomy\Application\Command\Category;

use Appto\Common\Infrastructure\PHPUnit\HandlerUnitTest;
use Appto\Taxonomy\Application\Command\Category\CreateCategoryCommand;
use Appto\Taxonomy\Application\Command\Category\CreateCategoryCommandHandler;
use Appto\Taxonomy\Domain\Category\CategoryRepository;
use Test\Unit\Appto\Taxonomy\Domain\Category\CategoryMother;
use Test\Unit\Appto\Taxonomy\Infrastructure\Persistence\CategoryRepositoryMock;

class CreateCategoryCommandHandlerTest extends HandlerUnitTest
{
    protected $repository;

    protected function setUp() : void
    {
        $this->repository = $this->repository
            ? $this->repository
            : new CategoryRepositoryMock($this->getMockBuilder(CategoryRepository::class));

        $this->handler = $this->handler
            ? $this->handler
            : new CreateCategoryCommandHandler($this->repository->mock());

        parent::setUp();
    }

    public function testShouldCreateCategory() : void
    {
        $category = CategoryMother::random();

        $command = new CreateCategoryCommand(
            $category->id(),
            $category->title(),
            $category->description(),
            $category->position()->value()
        );

        $this->repository->itShouldSave($category);

        ($this->handler)($command);
    }

    public function testShouldCreateCategoryWithoutDescription() : void
    {
        $category = CategoryMother::create(
            $this->faker->uuid,
            $this->faker->word,
            null,
            $this->faker->randomNumber()
        );

        $command = new CreateCategoryCommand(
            $category->id(),
            $category->title(),
            null,
            $category->position()->value()
        );

        $this->repository->itShouldSave($category);

        ($this->handler)($command);
        $this->assertEquals(null, $category->description());
    }

    public function testShouldCreateCategoryWithMinimumData() : void
    {
        $category = CategoryMother::create(
            $this->faker->uuid,
            $this->faker->word
        );

        $command = new CreateCategoryCommand(
            $category->id(),
            $category->title()
        );

        $this->repository->itShouldSave($category);

        ($this->handler)($command);
        $this->assertEquals(null, $category->description());
        $this->assertEquals(0, $category->position()->value());
    }


}
