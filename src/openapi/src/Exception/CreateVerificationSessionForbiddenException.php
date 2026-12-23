<?php

namespace Venne\OpenAPI\Exception;

class CreateVerificationSessionForbiddenException extends ForbiddenException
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
        parent::__construct('Your plan doesn\'t include Verify, or your trial has ended, or `logo_id` or `team_name` needs custom branding your plan doesn\'t include');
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