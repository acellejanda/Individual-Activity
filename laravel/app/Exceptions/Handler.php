<?php

namespace App\Exceptions;

use App\Traits\ApiResponses;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

class Handler extends ExceptionHandler
{
    use ApiResponses;

    public function render($request, Throwable $e)
    {
        if (! $request->is('api/*')) {
            return parent::render($request, $e);
        }

        $exception = $this->prepareException($this->mapException($e));

        if ($exception instanceof ValidationException) {
            $errors = [];

            foreach ($exception->errors() as $field => $messages) {
                foreach ($messages as $message) {
                    $errors[] = [
                        'status' => $exception->status,
                        'message' => $message,
                        'source' => $field,
                    ];
                }
            }

            return $this->error($errors, $exception->status);
        }

        $status = match (true) {
            $exception instanceof AuthenticationException => 401,
            $exception instanceof HttpExceptionInterface => $exception->getStatusCode(),
            default => 500,
        };

        $debug = config('app.debug');
        $message = $exception->getMessage();
        if (($status >= 500 && ! $debug) || $message === '') {
            $message = Response::$statusTexts[$status] ?? 'Server Error';
        }

        $error = ['status' => $status, 'message' => $message];
        if ($debug) {
            $error['source'] = ['file' => $e->getFile(), 'line' => $e->getLine()];
        }

        $response = $this->error([$error], $status);

        if ($exception instanceof HttpExceptionInterface) {
            $response->headers->add($exception->getHeaders());
        }

        return $response;
    }
}
