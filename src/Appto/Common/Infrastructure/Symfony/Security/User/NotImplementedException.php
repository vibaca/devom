<?php

declare(strict_types=1);

namespace Appto\Common\Infrastructure\Symfony\Security\User;

class NotImplementedException extends \RuntimeException
{
    public function __construct()
    {
        parent::__construct('method not implemented');
    }
}
