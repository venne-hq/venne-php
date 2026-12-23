<?php

namespace Venne\OpenAPI\Model;

class HttpErrorBody
{
    /**
     * The HTTP status code, repeated in the body.
     *
     * @var float
     */
    public float $statusCode;
    /**
     * A short string that identifies the error. Handle errors by `code`.
     *
     * @var string
     */
    public string $code;
    /**
     * A human-readable message about the error. It may change, so don't match on it.
     *
     * @var string
     */
    public string $message;
    /**
     * The parameter the error is about. Present only when the error is about one parameter.
     *
     * @var string
     */
    public string $param;
}