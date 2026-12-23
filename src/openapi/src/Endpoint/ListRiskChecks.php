<?php

namespace Venne\OpenAPI\Endpoint;

class ListRiskChecks extends \Venne\OpenAPI\Runtime\Client\BaseEndpoint implements \Venne\OpenAPI\Runtime\Client\Endpoint
{
    /**
     * Lists the risk checks you made with [Create a risk check](/api/v2/create-risk-check), newest first, leaving out erased ones.
     *
     * Filters can be combined.
     *
     * Returns a dictionary with a `data` property that contains up to `limit` risk checks. To get the next page, send `next_cursor` as `cursor`. See [Pagination](/pagination).
     * @param array{
     *    "account_id"?: string, //Only return risk checks run on this account. The ID of the account, prefixed with `acc_`.
     *    "batch_id"?: string, //Only return risk checks created by this batch. The ID of the batch, prefixed with `rcb_`.
     *    "reference_id"?: string, //Only return risk checks with this `reference_id`.
     *    "recommendation"?: string, //Only return risk checks with this `recommendation`.
     *    "created_at[gte]"?: string, //Only return risk checks created at or after this time, in ISO 8601 with a time zone.
     *    "created_at[lt]"?: string, //Only return risk checks created before this time, in ISO 8601 with a time zone.
     *    "limit"?: float, //A limit on the number of risk checks to return, between 1 and 100. Defaults to 10.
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
        return '/risk/checks';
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
        $optionsResolver->setDefined(['account_id', 'batch_id', 'reference_id', 'recommendation', 'created_at[gte]', 'created_at[lt]', 'limit', 'cursor']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('account_id', ['string']);
        $optionsResolver->addAllowedTypes('batch_id', ['string']);
        $optionsResolver->addAllowedTypes('reference_id', ['string']);
        $optionsResolver->addAllowedTypes('recommendation', ['string']);
        $optionsResolver->addAllowedTypes('created_at[gte]', ['string']);
        $optionsResolver->addAllowedTypes('created_at[lt]', ['string']);
        $optionsResolver->addAllowedTypes('limit', ['float']);
        $optionsResolver->addAllowedTypes('cursor', ['string']);
        return $optionsResolver;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Venne\OpenAPI\Exception\ListRiskChecksUnauthorizedException
     * @throws \Venne\OpenAPI\Exception\ListRiskChecksForbiddenException
     * @throws \Venne\OpenAPI\Exception\ListRiskChecksUnprocessableEntityException
     * @throws \Venne\OpenAPI\Exception\ListRiskChecksTooManyRequestsException
     * @throws \Venne\OpenAPI\Exception\ListRiskChecksServiceUnavailableException
     *
     * @return null|\Venne\OpenAPI\Model\ListRiskChecksResponse
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (is_null($contentType) === false && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Venne\OpenAPI\Model\ListRiskChecksResponse', 'json');
        }
        if (is_null($contentType) === false && (401 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\ListRiskChecksUnauthorizedException($serializer->deserialize($body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if (is_null($contentType) === false && (403 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\ListRiskChecksForbiddenException($serializer->deserialize($body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if (is_null($contentType) === false && (422 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\ListRiskChecksUnprocessableEntityException($serializer->deserialize($body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if (is_null($contentType) === false && (429 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\ListRiskChecksTooManyRequestsException($serializer->deserialize($body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if (is_null($contentType) === false && (503 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\ListRiskChecksServiceUnavailableException($serializer->deserialize($body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
    }
    public function getAuthenticationScopes(): array
    {
        return ['bearerAuth'];
    }
}