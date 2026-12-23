<?php

namespace Venne\OpenAPI\Exception;

class MonitorAccountUnprocessableEntityException extends UnprocessableEntityException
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
        parent::__construct('A parameter is missing or invalid, or the account has no name or date of birth');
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