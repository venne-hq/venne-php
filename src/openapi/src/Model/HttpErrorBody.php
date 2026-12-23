<?php

namespace Venne\OpenAPI\Model;

class HttpErrorBody
{
    /**
     * @var array
     */
    protected $initialized = [];
    public function isInitialized($property): bool
    {
        return array_key_exists($property, $this->initialized);
    }
    /**
     * The HTTP status code, repeated in the body.
     *
     * @var float
     */
    protected $statusCode;
    /**
     * A short string that identifies the error. Handle errors by `code`.
     *
     * @var string
     */
    protected $code;
    /**
     * A human-readable message about the error. It may change, so don't match on it.
     *
     * @var string
     */
    protected $message;
    /**
     * The parameter the error is about. Present only when the error is about one parameter.
     *
     * @var string
     */
    protected $param;
    /**
     * The HTTP status code, repeated in the body.
     *
     * @return float
     */
    public function getStatusCode(): float
    {
        return $this->statusCode;
    }
    /**
     * The HTTP status code, repeated in the body.
     *
     * @param float $statusCode
     *
     * @return self
     */
    public function setStatusCode(float $statusCode): self
    {
        $this->initialized['statusCode'] = true;
        $this->statusCode = $statusCode;
        return $this;
    }
    /**
     * A short string that identifies the error. Handle errors by `code`.
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * A short string that identifies the error. Handle errors by `code`.
     *
     * @param string $code
     *
     * @return self
     */
    public function setCode(string $code): self
    {
        $this->initialized['code'] = true;
        $this->code = $code;
        return $this;
    }
    /**
     * A human-readable message about the error. It may change, so don't match on it.
     *
     * @return string
     */
    public function getMessage(): string
    {
        return $this->message;
    }
    /**
     * A human-readable message about the error. It may change, so don't match on it.
     *
     * @param string $message
     *
     * @return self
     */
    public function setMessage(string $message): self
    {
        $this->initialized['message'] = true;
        $this->message = $message;
        return $this;
    }
    /**
     * The parameter the error is about. Present only when the error is about one parameter.
     *
     * @return string
     */
    public function getParam(): string
    {
        return $this->param;
    }
    /**
     * The parameter the error is about. Present only when the error is about one parameter.
     *
     * @param string $param
     *
     * @return self
     */
    public function setParam(string $param): self
    {
        $this->initialized['param'] = true;
        $this->param = $param;
        return $this;
    }
}