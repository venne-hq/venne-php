<?php

namespace Venne\OpenAPI\Exception;

class CreateRiskCheckForbiddenException extends ForbiddenException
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
        parent::__construct('Your plan doesn\'t include Risk, or your trial has ended, or `monitoring.enabled` is `true` and your plan doesn\'t include Alerts');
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