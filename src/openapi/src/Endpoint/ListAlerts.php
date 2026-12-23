<?php

namespace Venne\OpenAPI\Endpoint;

class ListAlerts extends \Venne\OpenAPI\Runtime\Client\BaseEndpoint implements \Venne\OpenAPI\Runtime\Client\Endpoint
{
    /**
     * Lists your alerts, newest first.
     *
     * Only monitored accounts get `AML` alerts. Every account can get `FRAUD` alerts.
     *
     * Each alert keeps the match as it was when the alert was raised. Only `status` and `reviewed_at` change, when you review it.
     *
     * Leaves out reviewed alerts unless you set `status`. To check whether an account has an alert to review, send `account_id` and `limit=1`.
     *
     * Returns a dictionary with a `data` property that contains up to `limit` alerts. To get the next page, send `next_cursor` as `cursor`. See [Pagination](/pagination).
     *
     * ### Sandbox
     *
     * Alerts aren't raised on their own in sandbox. [Trigger one from the dashboard](/sandbox#alerts).
     * @param array{
     *    "account_id"?: string, //The ID of an account, prefixed with `acc_`. Only its alerts are returned.
     *    "source"?: string, //Only return alerts from this `source`.
     *    "status"?: string, //Which alerts to return. Defaults to `NEW`.
     *    "limit"?: float, //A limit on the number of alerts to return, between 1 and 100. Defaults to 10.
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
        return '/alerts';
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
        $optionsResolver->setDefined(['account_id', 'source', 'status', 'limit', 'cursor']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('account_id', ['string']);
        $optionsResolver->addAllowedTypes('source', ['string']);
        $optionsResolver->addAllowedTypes('status', ['string']);
        $optionsResolver->addAllowedTypes('limit', ['float']);
        $optionsResolver->addAllowedTypes('cursor', ['string']);
        return $optionsResolver;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Venne\OpenAPI\Exception\ListAlertsUnauthorizedException
     * @throws \Venne\OpenAPI\Exception\ListAlertsForbiddenException
     * @throws \Venne\OpenAPI\Exception\ListAlertsUnprocessableEntityException
     * @throws \Venne\OpenAPI\Exception\ListAlertsTooManyRequestsException
     * @throws \Venne\OpenAPI\Exception\ListAlertsServiceUnavailableException
     *
     * @return null|\Venne\OpenAPI\Model\ListAlertsResponse
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (is_null($contentType) === false && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Venne\OpenAPI\Model\ListAlertsResponse', 'json');
        }
        if (is_null($contentType) === false && (401 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\ListAlertsUnauthorizedException($serializer->deserialize($body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if (is_null($contentType) === false && (403 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\ListAlertsForbiddenException($serializer->deserialize($body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if (is_null($contentType) === false && (422 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\ListAlertsUnprocessableEntityException($serializer->deserialize($body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if (is_null($contentType) === false && (429 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\ListAlertsTooManyRequestsException($serializer->deserialize($body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if (is_null($contentType) === false && (503 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\ListAlertsServiceUnavailableException($serializer->deserialize($body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
    }
    public function getAuthenticationScopes(): array
    {
        return ['bearerAuth'];
    }
}