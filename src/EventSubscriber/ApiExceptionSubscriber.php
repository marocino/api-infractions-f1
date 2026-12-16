<?php

namespace App\EventSubscriber;

use Psr\Log\LoggerInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\Exception\JsonException;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;

class ApiExceptionSubscriber implements EventSubscriberInterface
{
    public function __construct(private LoggerInterface $logger)
    {
    }

    public static function getSubscribedEvents(): array
    {
        return [KernelEvents::EXCEPTION => 'onKernelException'];
    }

    public function onKernelException(ExceptionEvent $event): void
    {
        $request = $event->getRequest();
        if (!str_starts_with($request->getPathInfo(), '/api/') || $event->hasResponse()) {
            return;
        }

        $exception = $event->getThrowable();
        $headers = [];
        $message = null;

        if ($this->isInvalidJson($exception)) {
            $status = Response::HTTP_BAD_REQUEST;
            $message = 'Invalid JSON body';
        } elseif ($exception instanceof HttpExceptionInterface) {
            $status = $exception->getStatusCode();
            $headers = $exception->getHeaders();
        } elseif ($exception instanceof AccessDeniedException) {
            $status = Response::HTTP_FORBIDDEN;
        } else {
            $status = Response::HTTP_INTERNAL_SERVER_ERROR;
        }

        if ($status >= 500) {
            $this->logger->error($exception->getMessage(), ['exception' => $exception]);
        } else {
            $this->logger->info($exception->getMessage(), ['status' => $status, 'path' => $request->getPathInfo()]);
        }

        $message ??= Response::$statusTexts[$status] ?? 'Error';

        $event->setResponse(new JsonResponse(['error' => $message], $status, $headers));
        $event->stopPropagation();
    }

    private function isInvalidJson(\Throwable $exception): bool
    {
        return $exception instanceof JsonException || $exception->getPrevious() instanceof JsonException;
    }
}
