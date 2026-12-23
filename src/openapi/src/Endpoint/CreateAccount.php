<?php

namespace Venne\OpenAPI\Endpoint;

class CreateAccount extends \Venne\OpenAPI\Runtime\Client\BaseEndpoint implements \Venne\OpenAPI\Runtime\Client\Endpoint
{
    /**
     * Create an account
     *
     * Creates an account for a person you check.
     * An account needs an email, or a first name, last name and date of birth.
     * A risk check sent with its `id` as `account_id` uses the account's details. See [Create a risk check](/api/v2/create-risk-check).
     * Returns the account.
     * ### Monitoring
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
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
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
     * @throws \Venne\OpenAPI\Exception\BadResponseException
     *
     * @return \Venne\OpenAPI\Model\AccountResponse
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (201 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\AccountResponse', 'json');
        }
        if ($contentType !== null && (401 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\CreateAccountUnauthorizedException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if ($contentType !== null && (403 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\CreateAccountForbiddenException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if ($contentType !== null && (405 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\CreateAccountMethodNotAllowedException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if ($contentType !== null && (413 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\CreateAccountRequestEntityTooLargeException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if ($contentType !== null && (422 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\CreateAccountUnprocessableEntityException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if ($contentType !== null && (429 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\CreateAccountTooManyRequestsException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if ($contentType !== null && (503 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\CreateAccountServiceUnavailableException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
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