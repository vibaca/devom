<?php

namespace Appto\Tests\Unit\Devotional\Infrastructure\Persistence;

use Appto\Devotional\Domain\Devotional\Devotional;
use Appto\Tests\Unit\Mock;
use PHPUnit\Framework\MockObject\MockBuilder;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class DevotionalRepositoryMock extends Mock
{
    private $repository;

    public function __construct(MockBuilder $mockBuilder)
    {
//        parent::__construct($mockBuilder);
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
