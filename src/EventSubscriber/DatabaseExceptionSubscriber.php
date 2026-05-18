<?php

namespace App\EventSubscriber;

use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\HttpFoundation\Response;

class DatabaseExceptionSubscriber implements EventSubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::EXCEPTION => 'onException',
        ];
    }

    public function onException(ExceptionEvent $event): void
    {
        $exception = $event->getThrowable();

        if ($exception instanceof UniqueConstraintViolationException) {

            $message = $exception->getMessage();

            preg_match("/Duplicate entry '(.+?)'/", $message, $matches);

            $value = $matches[1] ?? null;

            $response = new JsonResponse([
                'error' => $value
                ? "Record already exists: {$value}"
                : 'Record already exists'
            ], Response::HTTP_CONFLICT);

            $event->setResponse($response);
        }
    }
}