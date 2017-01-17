<?php

namespace App\Exceptions;

use Exception;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

/**
 * Class JsonableException
 *
 * A normal exception that lets us specify an HTTP status code. This gives a more meaningful JSON response.
 *
 * @package App\Exceptions
 */
class JsonableException extends Exception implements HttpExceptionInterface {

    private $statusCode;
    private $headers;

    /**
     * JsonableException constructor.
     *
     * @param string $message       Outputted exception message
     * @param int $httpStatusCode   HTTP status code
     * @param array $headers        Any response headers, in associative array format
     */
    public function __construct($message, $httpStatusCode = 400, array $headers = []) {
        $this->statusCode = $httpStatusCode;
        $this->headers = $headers;

        parent::__construct($message);
    }

    public function getStatusCode()
    {
        return $this->statusCode;
    }

    public function getHeaders()
    {
        return $this->headers;
    }
}