<?php

namespace Venne\OpenAPI\Exception;

class RestartVerificationSessionConflictException extends ConflictException
{
    /**
     * @var \Venne\OpenAPI\Model\HttpErrorBody
     */
    private $httpErrorBody;
    /**
     * @var \Psr\Http\Message\ResponseInterface
     */
    private $response;
    public function __construct(\Venne\OpenAPI\Model\HttpErrorBody $httpErrorBody, \Psr\Http\Message\ResponseInterface $response)
    {
        parent::__construct('The session is verified, cancelled, blocked or reviewed');
        $this->httpErrorBody = $httpErrorBody;
        $this->response = $response;
    }
    public function getHttpErrorBody(): \Venne\OpenAPI\Model\HttpErrorBody
    {
        return $this->httpErrorBody;
    }
    public function getResponse(): \Psr\Http\Message\ResponseInterface
    {
        return $this->response;
    }
}