<?php

namespace Venne\OpenAPI\Endpoint;

class CreateVerificationSession extends \Venne\OpenAPI\Runtime\Client\BaseEndpoint implements \Venne\OpenAPI\Runtime\Client\Endpoint
{
    /**
     * Create a verification session
     *
     * Creates a verification session, a hosted page where a person completes one of your flows.
     * | Send | For |
     * |---|---|
     * | `account_id` | Someone you've checked before. The session uses the account's details. To change them, use [Update an account](/api/v2/update-account). |
     * | `email` | Someone new. Add `first_name`, `last_name` and `date_of_birth` if you have them, and the person's evidence is checked against them. |
     * Returns the verification session. Send the person to its `url`. A closed account can't start a session. [Reopen it](/api/v2/reopen-account) first.
     * A person can have one session at a time per flow. A session stops counting once it has a result or expires. To start again sooner, [cancel it](/api/v2/cancel-verification-session) first.
     * ### Accounts
     * Every session belongs to an account. A session you create with `account_id` belongs to that account.
     * For someone new, Venne creates an account from the details you send, which you use to check their risk, monitor them and verify them again. When they finish, any detail the account is missing is filled in from their verified evidence, including their face. Details already on the account don't change.
     * Use the session's `account_id` for the person's later sessions. A session without it creates another account.
     * ### Branding
     * A session shows the flow's team name and logo. To change them for this session, send `team_name` or `logo_id`. Both need custom branding on your plan.
     * ### Sandbox
     * A sandbox secret key needs a sandbox flow. Create one in your sandbox dashboard and send its ID. A tag on `email` decides how the session ends. See [Sandbox mode](/sandbox#verification-sessions).
     * @param \Venne\OpenAPI\Model\CreateSessionRequest $requestBody
     */
    public function __construct(\Venne\OpenAPI\Model\CreateSessionRequest $requestBody)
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
        return '/verify/sessions';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if ($this->body instanceof \Venne\OpenAPI\Model\CreateSessionRequest) {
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
     * @throws \Venne\OpenAPI\Exception\CreateVerificationSessionUnauthorizedException
     * @throws \Venne\OpenAPI\Exception\CreateVerificationSessionForbiddenException
     * @throws \Venne\OpenAPI\Exception\CreateVerificationSessionMethodNotAllowedException
     * @throws \Venne\OpenAPI\Exception\CreateVerificationSessionConflictException
     * @throws \Venne\OpenAPI\Exception\CreateVerificationSessionRequestEntityTooLargeException
     * @throws \Venne\OpenAPI\Exception\CreateVerificationSessionUnprocessableEntityException
     * @throws \Venne\OpenAPI\Exception\CreateVerificationSessionTooManyRequestsException
     * @throws \Venne\OpenAPI\Exception\CreateVerificationSessionServiceUnavailableException
     * @throws \Venne\OpenAPI\Exception\BadResponseException
     *
     * @return \Venne\OpenAPI\Model\CreateSessionResponse
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (201 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\CreateSessionResponse', 'json');
        }
        if ($contentType !== null && (401 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\CreateVerificationSessionUnauthorizedException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if ($contentType !== null && (403 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\CreateVerificationSessionForbiddenException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if ($contentType !== null && (405 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\CreateVerificationSessionMethodNotAllowedException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if ($contentType !== null && (409 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\CreateVerificationSessionConflictException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if ($contentType !== null && (413 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\CreateVerificationSessionRequestEntityTooLargeException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if ($contentType !== null && (422 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\CreateVerificationSessionUnprocessableEntityException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if ($contentType !== null && (429 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\CreateVerificationSessionTooManyRequestsException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if ($contentType !== null && (503 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\CreateVerificationSessionServiceUnavailableException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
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