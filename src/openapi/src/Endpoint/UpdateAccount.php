<?php

namespace Venne\OpenAPI\Endpoint;

class UpdateAccount extends \Venne\OpenAPI\Runtime\Client\BaseEndpoint implements \Venne\OpenAPI\Runtime\Client\Endpoint
{
    protected $id;
    /**
     * Updates an account with the fields you send, leaving the rest unchanged.
     *
     * Setting `email`, `phone`, `address` or `face_scan_id` to `null` removes it. If the account is blocked, a new email address or face is blocked too. Erasing the account deletes them.
     *
     * Returns the updated account. A closed account can't be updated. [Reopen it](/api/v2/reopen-account) first.
     * @param string $id The ID of the account, prefixed with `acc_`.
     * @param \Venne\OpenAPI\Model\UpdateAccountRequest $requestBody
     */
    public function __construct(string $id, \Venne\OpenAPI\Model\UpdateAccountRequest $requestBody)
    {
        $this->id = $id;
        $this->body = $requestBody;
    }
    use \Venne\OpenAPI\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'PATCH';
    }
    public function getUri(): string
    {
        return str_replace(['{id}'], [rawurlencode($this->id)], '/accounts/{id}');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer, $streamFactory = null): array
    {
        if ($this->body instanceof \Venne\OpenAPI\Model\UpdateAccountRequest) {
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
     * @throws \Venne\OpenAPI\Exception\UpdateAccountUnauthorizedException
     * @throws \Venne\OpenAPI\Exception\UpdateAccountForbiddenException
     * @throws \Venne\OpenAPI\Exception\UpdateAccountNotFoundException
     * @throws \Venne\OpenAPI\Exception\UpdateAccountMethodNotAllowedException
     * @throws \Venne\OpenAPI\Exception\UpdateAccountConflictException
     * @throws \Venne\OpenAPI\Exception\UpdateAccountRequestEntityTooLargeException
     * @throws \Venne\OpenAPI\Exception\UpdateAccountUnprocessableEntityException
     * @throws \Venne\OpenAPI\Exception\UpdateAccountTooManyRequestsException
     * @throws \Venne\OpenAPI\Exception\UpdateAccountServiceUnavailableException
     *
     * @return null|\Venne\OpenAPI\Model\AccountResponse
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (is_null($contentType) === false && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Venne\OpenAPI\Model\AccountResponse', 'json');
        }
        if (is_null($contentType) === false && (401 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\UpdateAccountUnauthorizedException($serializer->deserialize($body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if (is_null($contentType) === false && (403 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\UpdateAccountForbiddenException($serializer->deserialize($body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if (is_null($contentType) === false && (404 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\UpdateAccountNotFoundException($serializer->deserialize($body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if (is_null($contentType) === false && (405 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\UpdateAccountMethodNotAllowedException($serializer->deserialize($body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if (is_null($contentType) === false && (409 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\UpdateAccountConflictException($serializer->deserialize($body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if (is_null($contentType) === false && (413 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\UpdateAccountRequestEntityTooLargeException($serializer->deserialize($body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if (is_null($contentType) === false && (422 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\UpdateAccountUnprocessableEntityException($serializer->deserialize($body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if (is_null($contentType) === false && (429 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\UpdateAccountTooManyRequestsException($serializer->deserialize($body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if (is_null($contentType) === false && (503 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\UpdateAccountServiceUnavailableException($serializer->deserialize($body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
    }
    public function getAuthenticationScopes(): array
    {
        return ['bearerAuth'];
    }
}