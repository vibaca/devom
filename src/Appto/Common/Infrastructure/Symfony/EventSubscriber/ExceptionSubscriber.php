<?php

declare(strict_types = 1);

namespace Appto\Common\Infrastructure\Symfony\EventSubscriber;

use Appto\Common\Infrastructure\Symfony\Exception\ExceptionsHttpStatusCodeMapping;
use Exception;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\GetResponseForExceptionEvent;
use Symfony\Component\HttpKernel\KernelEvents;

final class ExceptionSubscriber implements EventSubscriberInterface
{
    private $exceptionHandler;

    public function __construct(ExceptionsHttpStatusCodeMapping $exceptionHandler)
    {
        $this->exceptionHandler = $exceptionHandler;
    }

    public static function getSubscribedEvents(): array
    {
        return [KernelEvents::EXCEPTION => ['onKernelException', 0]];
    }

    public function onKernelException(GetResponseForExceptionEvent $event): void
    {
        $exception      = $event->getException();
        var_dump(get_class($exception));
        $event->setResponse($this->createResponseFromErrorException($exception));
    }

    private function createResponseFromErrorException(Exception $exception): Response
    {
        $statusCode = $this->exceptionHandler->statusCode($exception);
        $data = [
            'code'    => $statusCode,
            'message' => $exception->getMessage(),
        ];

        return new JsonResponse($data, $statusCode);
    }
}
