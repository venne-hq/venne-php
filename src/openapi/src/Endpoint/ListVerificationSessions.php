<?php

namespace Venne\OpenAPI\Endpoint;

class ListVerificationSessions extends \Venne\OpenAPI\Runtime\Client\BaseEndpoint implements \Venne\OpenAPI\Runtime\Client\Endpoint
{
    /**
     * Lists your verification sessions, newest first, leaving out erased ones.
     *
     * Filters can be combined.
     *
     * Returns a dictionary with a `data` property that contains up to `limit` verification sessions. To get the next page, send `next_cursor` as `cursor`. See [Pagination](/pagination).
     * @param array{
     *    "account_id"?: string, //Only return sessions for this account. The ID of the account, prefixed with `acc_`.
     *    "flow_id"?: string, //Only return sessions for this flow. The ID of the flow.
     *    "reference_id"?: string, //Only return sessions with this `reference_id`.
     *    "status"?: string, //Only return sessions with this `status`.
     *    "created_at[gte]"?: string, //Only return sessions created at or after this time, in ISO 8601 with a time zone.
     *    "created_at[lt]"?: string, //Only return sessions created before this time, in ISO 8601 with a time zone.
     *    "limit"?: float, //A limit on the number of sessions to return, between 1 and 100. Defaults to 10.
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
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer, $streamFactory = null): array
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
        $optionsResolver->addAllowedTypes('limit', ['float']);
        $optionsResolver->addAllowedTypes('cursor', ['string']);
        return $optionsResolver;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Venne\OpenAPI\Exception\ListVerificationSessionsUnauthorizedException
     * @throws \Venne\OpenAPI\Exception\ListVerificationSessionsForbiddenException
     * @throws \Venne\OpenAPI\Exception\ListVerificationSessionsUnprocessableEntityException
     * @throws \Venne\OpenAPI\Exception\ListVerificationSessionsTooManyRequestsException
     * @throws \Venne\OpenAPI\Exception\ListVerificationSessionsServiceUnavailableException
     *
     * @return null|\Venne\OpenAPI\Model\ListSessionsResponse
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (is_null($contentType) === false && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Venne\OpenAPI\Model\ListSessionsResponse', 'json');
        }
        if (is_null($contentType) === false && (401 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\ListVerificationSessionsUnauthorizedException($serializer->deserialize($body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if (is_null($contentType) === false && (403 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\ListVerificationSessionsForbiddenException($serializer->deserialize($body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if (is_null($contentType) === false && (422 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\ListVerificationSessionsUnprocessableEntityException($serializer->deserialize($body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if (is_null($contentType) === false && (429 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\ListVerificationSessionsTooManyRequestsException($serializer->deserialize($body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if (is_null($contentType) === false && (503 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\ListVerificationSessionsServiceUnavailableException($serializer->deserialize($body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
    }
    public function getAuthenticationScopes(): array
    {
        return ['bearerAuth'];
    }
}