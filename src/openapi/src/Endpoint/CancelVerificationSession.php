<?php

namespace Venne\OpenAPI\Endpoint;

class CancelVerificationSession extends \Venne\OpenAPI\Runtime\Client\BaseEndpoint implements \Venne\OpenAPI\Runtime\Client\Endpoint
{
    protected $id;
    /**
     * Cancel a verification session
     *
     * Cancels a verification session, so the person can no longer complete it.
     * Returns the cancelled verification session. Only a session that's `IN_PROGRESS` or `EXPIRED` can be cancelled.
     * @param string $id The ID of the verification session, prefixed with `vs_`.
     */
    public function __construct(string $id)
    {
        $this->id = $id;
    }
    use \Venne\OpenAPI\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return str_replace(['{id}'], [rawurlencode($this->id)], '/verify/sessions/{id}/cancel');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        return ['Accept' => ['application/json']];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Venne\OpenAPI\Exception\CancelVerificationSessionUnauthorizedException
     * @throws \Venne\OpenAPI\Exception\CancelVerificationSessionForbiddenException
     * @throws \Venne\OpenAPI\Exception\CancelVerificationSessionNotFoundException
     * @throws \Venne\OpenAPI\Exception\CancelVerificationSessionMethodNotAllowedException
     * @throws \Venne\OpenAPI\Exception\CancelVerificationSessionConflictException
     * @throws \Venne\OpenAPI\Exception\CancelVerificationSessionUnprocessableEntityException
     * @throws \Venne\OpenAPI\Exception\CancelVerificationSessionTooManyRequestsException
     * @throws \Venne\OpenAPI\Exception\CancelVerificationSessionServiceUnavailableException
     * @throws \Venne\OpenAPI\Exception\BadResponseException
     *
     * @return \Venne\OpenAPI\Model\RetrieveSessionResponse
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\RetrieveSessionResponse', 'json');
        }
        if ($contentType !== null && (401 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\CancelVerificationSessionUnauthorizedException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if ($contentType !== null && (403 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\CancelVerificationSessionForbiddenException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if ($contentType !== null && (404 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\CancelVerificationSessionNotFoundException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if ($contentType !== null && (405 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\CancelVerificationSessionMethodNotAllowedException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if ($contentType !== null && (409 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\CancelVerificationSessionConflictException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if ($contentType !== null && (422 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\CancelVerificationSessionUnprocessableEntityException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if ($contentType !== null && (429 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\CancelVerificationSessionTooManyRequestsException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if ($contentType !== null && (503 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\CancelVerificationSessionServiceUnavailableException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        throw new \Venne\OpenAPI\Exception\BadResponseException($status, $body, $response);
    }
    public function getAuthenticationScopes(): array
    {
        return [['bearerAuth']];
    }
    public function getFetchMode(): string
    {
        return \Jane\Component\OpenApiRuntime\Client\FetchMode::Eager->value;
    }
    public function getTargetClass(): ?string
    {
        return null;
    }
}