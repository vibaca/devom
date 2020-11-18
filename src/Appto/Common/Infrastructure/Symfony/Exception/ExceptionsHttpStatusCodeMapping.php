<?php

declare(strict_types = 1);

namespace Appto\Common\Infrastructure\Symfony\Exception;

use InvalidArgumentException;
use Symfony\Component\HttpFoundation\Response;

final class ExceptionsHttpStatusCodeMapping
{
    private $exceptions = [
        InvalidArgumentException::class => Response::HTTP_BAD_REQUEST,
        \DomainException::class => Response::HTTP_CONFLICT,
    ];

    public function register($exceptionClass, $statusCode): void
    {
        $this->exceptions[$exceptionClass] = $statusCode;
    }

    public function statusCode(\Exception $exception): int
    {
        foreach ($this->exceptions as $exceptionClass=>$code){
            if($exception instanceof $exceptionClass){
                return $code;
            }
        }

        return Response::HTTP_INTERNAL_SERVER_ERROR;
    }
}
