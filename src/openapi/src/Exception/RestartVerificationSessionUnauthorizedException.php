<?php

namespace Venne\OpenAPI\Exception;

class RestartVerificationSessionUnauthorizedException extends UnauthorizedException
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
        parent::__construct('Missing, invalid or expired access token');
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