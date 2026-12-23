<?php

namespace Venne\OpenAPI\Exception;

class CreateVerificationSessionUnprocessableEntityException extends UnprocessableEntityException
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
        parent::__construct('A parameter is missing or invalid, or the flow isn\'t published, or the account has no email address');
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