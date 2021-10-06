<?php

declare(strict_types=1);

namespace Appto\Devotional\Domain\Devotional;

use Appto\Common\Domain\Nullable;
use Appto\Common\Domain\StringValueObject;

class BibleReference extends StringValueObject implements Nullable
{
    protected function guard(string $value): void
    {
        if (empty($value)) {
            throw new InvalidBibleReferenceException($value);
        }
    }

    public function isNull(): bool
    {
        return null == $this->value;
    }
}
