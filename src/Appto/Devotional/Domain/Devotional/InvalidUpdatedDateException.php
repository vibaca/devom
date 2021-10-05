<?php

declare(strict_types=1);

namespace Appto\Devotional\Domain\Devotional;

use Appto\Common\Domain\DateTime\DateTime;

class InvalidUpdatedDateException extends \DomainException
{
    public function __construct(DateTime $updatedAt, DateTime $createdAt)
    {
        parent::__construct(
            sprintf(
                'Invalid Updated At <%s>, It needs to be greater or equal than Created At <%s>',
                $updatedAt->toString(),
                $createdAt->toString()
            )
        );
    }
}
