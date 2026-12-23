<?php

namespace Venne\OpenAPI\Endpoint;

class GetVerificationSession extends \Venne\OpenAPI\Runtime\Client\BaseEndpoint implements \Venne\OpenAPI\Runtime\Client\Endpoint
{
    protected $id;
    /**
     * Retrieve a verification session
     *
     * Retrieves the details of a verification session you created.
     * Returns the verification session. An erased session returns its `id` with `deleted` set to `true`.
     * @param string $id The ID of the verification session, prefixed with `vs_`.
     */
    public function __construct(string $id)
    {
        $this->id = $id;
    }
    use \Venne\OpenAPI\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return str_replace(['{id}'], [rawurlencode($this->id)], '/verify/sessions/{id}');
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
     * @throws \Venne\OpenAPI\Exception\GetVerificationSessionUnauthorizedException
     * @throws \Venne\OpenAPI\Exception\GetVerificationSessionForbiddenException
     * @throws \Venne\OpenAPI\Exception\GetVerificationSessionNotFoundException
     * @throws \Venne\OpenAPI\Exception\GetVerificationSessionTooManyRequestsException
     * @throws \Venne\OpenAPI\Exception\GetVerificationSessionServiceUnavailableException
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
            throw new \Venne\OpenAPI\Exception\GetVerificationSessionUnauthorizedException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if ($contentType !== null && (403 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\GetVerificationSessionForbiddenException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if ($contentType !== null && (404 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\GetVerificationSessionNotFoundException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if ($contentType !== null && (429 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\GetVerificationSessionTooManyRequestsException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if ($contentType !== null && (503 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\GetVerificationSessionServiceUnavailableException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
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
        return \Venne\OpenAPI\Model\RetrieveSessionResponse::class;
    }
}