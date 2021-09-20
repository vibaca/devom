<?php

declare(strict_types=1);

namespace Appto\Devotional\Domain\Devotional;

interface UniqueDevotionalValidator
{
    public function validate(Devotional $devotional): void;
}
