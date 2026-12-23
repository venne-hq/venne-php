<?php

namespace Venne\OpenAPI\Endpoint;

class CreateAccount extends \Venne\OpenAPI\Runtime\Client\BaseEndpoint implements \Venne\OpenAPI\Runtime\Client\Endpoint
{
    /**
     * Creates an account for a person you check.
     *
     * An account needs an email, or a first name, last name and date of birth.
     *
     * A risk check sent with its `id` as `account_id` uses the account's details. See [Create a risk check](/api/v2/create-risk-check).
     *
     * Returns the account.
     *
     * ### Monitoring
     *
     * A new account is monitored unless you send `monitoring: { enabled: false }`. Monitoring needs a name and date of birth. Until the account has both, `monitoring.pending_details` lists what's missing, and monitoring starts once you add them with [Update an account](/api/v2/update-account).
     * @param \Venne\OpenAPI\Model\CreateAccountRequest $requestBody
     */
    public function __construct(\Venne\OpenAPI\Model\CreateAccountRequest $requestBody)
    {
        $this->body = $requestBody;
    }
    use \Venne\OpenAPI\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return '/accounts';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer, $streamFactory = null): array
    {
        if ($this->body instanceof \Venne\OpenAPI\Model\CreateAccountRequest) {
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
     * @throws \Venne\OpenAPI\Exception\CreateAccountUnauthorizedException
     * @throws \Venne\OpenAPI\Exception\CreateAccountForbiddenException
     * @throws \Venne\OpenAPI\Exception\CreateAccountMethodNotAllowedException
     * @throws \Venne\OpenAPI\Exception\CreateAccountRequestEntityTooLargeException
     * @throws \Venne\OpenAPI\Exception\CreateAccountUnprocessableEntityException
     * @throws \Venne\OpenAPI\Exception\CreateAccountTooManyRequestsException
     * @throws \Venne\OpenAPI\Exception\CreateAccountServiceUnavailableException
     *
     * @return null|\Venne\OpenAPI\Model\AccountResponse
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (is_null($contentType) === false && (201 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Venne\OpenAPI\Model\AccountResponse', 'json');
        }
        if (is_null($contentType) === false && (401 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\CreateAccountUnauthorizedException($serializer->deserialize($body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if (is_null($contentType) === false && (403 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\CreateAccountForbiddenException($serializer->deserialize($body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if (is_null($contentType) === false && (405 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\CreateAccountMethodNotAllowedException($serializer->deserialize($body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if (is_null($contentType) === false && (413 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\CreateAccountRequestEntityTooLargeException($serializer->deserialize($body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if (is_null($contentType) === false && (422 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\CreateAccountUnprocessableEntityException($serializer->deserialize($body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if (is_null($contentType) === false && (429 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\CreateAccountTooManyRequestsException($serializer->deserialize($body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if (is_null($contentType) === false && (503 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\CreateAccountServiceUnavailableException($serializer->deserialize($body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
    }
    public function getAuthenticationScopes(): array
    {
        return ['bearerAuth'];
    }
}