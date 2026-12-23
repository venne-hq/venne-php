<?php

namespace Venne\OpenAPI\Exception;

class CreateRiskCheckConflictException extends ConflictException
{
    public function __construct(
        /**
         * @var \Venne\OpenAPI\Model\HttpErrorBody
         */
        private readonly \Venne\OpenAPI\Model\HttpErrorBody $httpErrorBody,
        /**
         * @var \Symfony\Contracts\HttpClient\ResponseInterface
         */
        private readonly \Symfony\Contracts\HttpClient\ResponseInterface $response
    )
    {
        parent::__construct('The account is closed, or was merged into another');
    }
    public function getHttpErrorBody(): \Venne\OpenAPI\Model\HttpErrorBody
    {
        return $this->httpErrorBody;
    }
    public function getResponse(): \Symfony\Contracts\HttpClient\ResponseInterface
    {
        return $this->response;
    }
}