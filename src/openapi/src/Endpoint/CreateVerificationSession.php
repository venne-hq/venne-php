<?php

namespace Venne\OpenAPI\Endpoint;

class CreateVerificationSession extends \Venne\OpenAPI\Runtime\Client\BaseEndpoint implements \Venne\OpenAPI\Runtime\Client\Endpoint
{
    /**
     * Creates a verification session, a hosted page where a person completes one of your flows.
     *
     * | Send | For |
     * |---|---|
     * | `account_id` | Someone you've checked before. The session uses the account's details. To change them, use [Update an account](/api/v2/update-account). |
     * | `email` | Someone new. Add `first_name`, `last_name` and `date_of_birth` if you have them, and the person's evidence is checked against them. |
     *
     * Returns the verification session. Send the person to its `url`. A closed account can't start a session. [Reopen it](/api/v2/reopen-account) first.
     *
     * A person can have one session at a time per flow. A session stops counting once it has a result or expires. To start again sooner, [cancel it](/api/v2/cancel-verification-session) first.
     *
     * ### Accounts
     *
     * Every session belongs to an account. A session you create with `account_id` belongs to that account.
     *
     * For someone new, Venne creates an account from the details you send, which you use to check their risk, monitor them and verify them again. When they finish, any detail the account is missing is filled in from their verified evidence. Details already on the account don't change.
     *
     * Use the session's `account_id` for the person's later sessions. A session without it creates another account.
     *
     * ### Branding
     *
     * A session shows the flow's team name and logo. To change them for this session, send `team_name` or `logo_id`. Both need custom branding on your plan.
     *
     * ### Sandbox
     *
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
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer, $streamFactory = null): array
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
     *
     * @return null|\Venne\OpenAPI\Model\CreateSessionResponse
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (is_null($contentType) === false && (201 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Venne\OpenAPI\Model\CreateSessionResponse', 'json');
        }
        if (is_null($contentType) === false && (401 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\CreateVerificationSessionUnauthorizedException($serializer->deserialize($body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if (is_null($contentType) === false && (403 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\CreateVerificationSessionForbiddenException($serializer->deserialize($body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if (is_null($contentType) === false && (405 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\CreateVerificationSessionMethodNotAllowedException($serializer->deserialize($body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if (is_null($contentType) === false && (409 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\CreateVerificationSessionConflictException($serializer->deserialize($body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if (is_null($contentType) === false && (413 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\CreateVerificationSessionRequestEntityTooLargeException($serializer->deserialize($body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if (is_null($contentType) === false && (422 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\CreateVerificationSessionUnprocessableEntityException($serializer->deserialize($body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if (is_null($contentType) === false && (429 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\CreateVerificationSessionTooManyRequestsException($serializer->deserialize($body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if (is_null($contentType) === false && (503 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\CreateVerificationSessionServiceUnavailableException($serializer->deserialize($body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
    }
    public function getAuthenticationScopes(): array
    {
        return ['bearerAuth'];
    }
}