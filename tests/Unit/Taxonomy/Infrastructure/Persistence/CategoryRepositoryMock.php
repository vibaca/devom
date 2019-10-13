<?php

namespace Appto\Tests\Unit\Taxonomy\Infrastructure\Persistence;

use Appto\Taxonomy\Domain\Category\Category;
use Appto\Tests\Unit\Mock;
use PHPUnit\Framework\MockObject\MockBuilder;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class CategoryRepositoryMock extends Mock
{
    private $repository;

    public function __construct(MockBuilder $mockBuilder)
    {
        $this->repository = $mockBuilder->getMock();
    }

    public function mock() : MockObject
    {
        return $this->repository;
    }

    public function itShouldSave(Category $category) : void
    {
        $this->mock()
            ->expects(TestCase::once())
            ->method('save')
            ->with(TestCase::equalTo($category));
    }
}
