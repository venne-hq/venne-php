<?php

namespace Venne\OpenAPI\Endpoint;

class ShareVerificationSession extends \Venne\OpenAPI\Runtime\Client\BaseEndpoint implements \Venne\OpenAPI\Runtime\Client\Endpoint
{
    protected $id;
    /**
     * Share a verification session
     *
     * Creates a link to a verification session's results page.
     * Anyone with the link can open it without signing in, until `expires_at` or until the session is erased.
     * Returns the share link.
     * @param string $id The ID of the verification session, prefixed with `vs_`.
     * @param null|\Venne\OpenAPI\Model\ShareSessionRequest $requestBody
     */
    public function __construct(string $id, ?\Venne\OpenAPI\Model\ShareSessionRequest $requestBody = null)
    {
        $this->id = $id;
        $this->body = $requestBody;
    }
    use \Venne\OpenAPI\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return str_replace(['{id}'], [rawurlencode($this->id)], '/verify/sessions/{id}/share');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if ($this->body instanceof \Venne\OpenAPI\Model\ShareSessionRequest) {
            return [['Content-Type' => ['application/json']], \Venne\OpenAPI\Runtime\Client\JsonPayload::encode($serializer, $this->body)];
        }
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        return ['Accept' => ['application/json']];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Venne\OpenAPI\Exception\ShareVerificationSessionUnauthorizedException
     * @throws \Venne\OpenAPI\Exception\ShareVerificationSessionForbiddenException
     * @throws \Venne\OpenAPI\Exception\ShareVerificationSessionNotFoundException
     * @throws \Venne\OpenAPI\Exception\ShareVerificationSessionMethodNotAllowedException
     * @throws \Venne\OpenAPI\Exception\ShareVerificationSessionRequestEntityTooLargeException
     * @throws \Venne\OpenAPI\Exception\ShareVerificationSessionUnprocessableEntityException
     * @throws \Venne\OpenAPI\Exception\ShareVerificationSessionTooManyRequestsException
     * @throws \Venne\OpenAPI\Exception\ShareVerificationSessionServiceUnavailableException
     * @throws \Venne\OpenAPI\Exception\BadResponseException
     *
     * @return \Venne\OpenAPI\Model\ShareSessionResponse
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\ShareSessionResponse', 'json');
        }
        if ($contentType !== null && (401 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\ShareVerificationSessionUnauthorizedException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if ($contentType !== null && (403 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\ShareVerificationSessionForbiddenException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if ($contentType !== null && (404 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\ShareVerificationSessionNotFoundException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if ($contentType !== null && (405 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\ShareVerificationSessionMethodNotAllowedException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if ($contentType !== null && (413 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\ShareVerificationSessionRequestEntityTooLargeException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if ($contentType !== null && (422 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\ShareVerificationSessionUnprocessableEntityException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if ($contentType !== null && (429 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\ShareVerificationSessionTooManyRequestsException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if ($contentType !== null && (503 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\ShareVerificationSessionServiceUnavailableException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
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