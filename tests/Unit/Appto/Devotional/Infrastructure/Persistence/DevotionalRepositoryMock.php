<?php

namespace Test\Unit\Appto\Devotional\Infrastructure\Persistence;

use Appto\Common\Infrastructure\PHPUnit\Mock;
use Appto\Devotional\Domain\Devotional\Devotional;
use PHPUnit\Framework\MockObject\MockBuilder;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class DevotionalRepositoryMock extends Mock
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

    public function itShouldSave(Devotional $devotional) : void
    {
        $this->mock()
            ->expects(TestCase::once())
            ->method('save')
            ->with(TestCase::equalTo($devotional));
    }
}
