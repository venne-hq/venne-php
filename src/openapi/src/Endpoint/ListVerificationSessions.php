<?php

namespace Venne\OpenAPI\Endpoint;

class ListVerificationSessions extends \Venne\OpenAPI\Runtime\Client\BaseEndpoint implements \Venne\OpenAPI\Runtime\Client\Endpoint
{
    /**
     * List verification sessions
     *
     * Lists your verification sessions, newest first, leaving out erased ones.
     * Filters can be combined.
     * Returns a dictionary with a `data` property that contains up to `limit` verification sessions. To get the next page, send `next_cursor` as `cursor`. See [Pagination](/pagination).
     * @param array{
     *    "account_id"?: string, //Only return sessions for this account. The ID of the account, prefixed with `acc_`.
     *    "flow_id"?: string, //Only return sessions for this flow. The ID of the flow.
     *    "reference_id"?: string, //Only return sessions with this `reference_id`.
     *    "status"?: string, //Only return sessions with this `status`.
     *    "created_at[gte]"?: string, //Only return sessions created at or after this time, in ISO 8601 with a time zone.
     *    "created_at[lt]"?: string, //Only return sessions created before this time, in ISO 8601 with a time zone.
     *    "limit"?: int|float, //A limit on the number of sessions to return, between 1 and 100. Defaults to 10.
     *    "cursor"?: string, //The `next_cursor` from the page before. Leave it out for the first page.
     * } $queryParameters
     */
    public function __construct(array $queryParameters = [])
    {
        $this->queryParameters = $queryParameters;
    }
    use \Venne\OpenAPI\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return '/verify/sessions';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        return ['Accept' => ['application/json']];
    }
    protected function getQueryOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getQueryOptionsResolver();
        $optionsResolver->setDefined(['account_id', 'flow_id', 'reference_id', 'status', 'created_at[gte]', 'created_at[lt]', 'limit', 'cursor']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('account_id', ['string']);
        $optionsResolver->addAllowedTypes('flow_id', ['string']);
        $optionsResolver->addAllowedTypes('reference_id', ['string']);
        $optionsResolver->addAllowedTypes('status', ['string']);
        $optionsResolver->addAllowedTypes('created_at[gte]', ['string']);
        $optionsResolver->addAllowedTypes('created_at[lt]', ['string']);
        $optionsResolver->addAllowedTypes('limit', ['int', 'float']);
        $optionsResolver->addAllowedTypes('cursor', ['string']);
        return $optionsResolver;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Venne\OpenAPI\Exception\ListVerificationSessionsUnauthorizedException
     * @throws \Venne\OpenAPI\Exception\ListVerificationSessionsForbiddenException
     * @throws \Venne\OpenAPI\Exception\ListVerificationSessionsConflictException
     * @throws \Venne\OpenAPI\Exception\ListVerificationSessionsUnprocessableEntityException
     * @throws \Venne\OpenAPI\Exception\ListVerificationSessionsTooManyRequestsException
     * @throws \Venne\OpenAPI\Exception\ListVerificationSessionsServiceUnavailableException
     * @throws \Venne\OpenAPI\Exception\BadResponseException
     *
     * @return \Venne\OpenAPI\Model\ListSessionsResponse
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\ListSessionsResponse', 'json');
        }
        if ($contentType !== null && (401 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\ListVerificationSessionsUnauthorizedException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if ($contentType !== null && (403 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\ListVerificationSessionsForbiddenException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if ($contentType !== null && (409 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\ListVerificationSessionsConflictException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if ($contentType !== null && (422 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\ListVerificationSessionsUnprocessableEntityException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if ($contentType !== null && (429 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\ListVerificationSessionsTooManyRequestsException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if ($contentType !== null && (503 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\ListVerificationSessionsServiceUnavailableException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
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
        return \Venne\OpenAPI\Model\ListSessionsResponse::class;
    }
}