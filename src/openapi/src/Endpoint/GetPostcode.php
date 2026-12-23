<?php

namespace Venne\OpenAPI\Endpoint;

class GetPostcode extends \Venne\OpenAPI\Runtime\Client\BaseEndpoint implements \Venne\OpenAPI\Runtime\Client\Endpoint
{
    protected $postcode;
    /**
     * Retrieves a UK postcode and every address at it.
     *
     * Send any of them straight to `address` in [Create an account](/api/v2/create-account) or [Create a risk check](/api/v2/create-risk-check).
     *
     * Returns the postcode.
     *
     * ### Sandbox
     *
     * Only `SW1A 2AA`, `NW1 6XE` and `AB11 6BH` have addresses. No other postcode is found.
     * @param string $postcode The UK postcode. Spaces and letter case don't matter.
     */
    public function __construct(string $postcode)
    {
        $this->postcode = $postcode;
    }
    use \Venne\OpenAPI\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return str_replace(['{postcode}'], [rawurlencode($this->postcode)], '/postcodes/{postcode}');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer, $streamFactory = null): array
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
     * @throws \Venne\OpenAPI\Exception\GetPostcodeUnauthorizedException
     * @throws \Venne\OpenAPI\Exception\GetPostcodeForbiddenException
     * @throws \Venne\OpenAPI\Exception\GetPostcodeNotFoundException
     * @throws \Venne\OpenAPI\Exception\GetPostcodeTooManyRequestsException
     * @throws \Venne\OpenAPI\Exception\GetPostcodeServiceUnavailableException
     *
     * @return null|\Venne\OpenAPI\Model\PostcodeResponse
     */
    protected function transformResponseBody(\Psr\Http\Message\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = (string) $response->getBody();
        if (is_null($contentType) === false && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'Venne\OpenAPI\Model\PostcodeResponse', 'json');
        }
        if (is_null($contentType) === false && (401 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\GetPostcodeUnauthorizedException($serializer->deserialize($body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if (is_null($contentType) === false && (403 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\GetPostcodeForbiddenException($serializer->deserialize($body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if (is_null($contentType) === false && (404 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\GetPostcodeNotFoundException($serializer->deserialize($body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if (is_null($contentType) === false && (429 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\GetPostcodeTooManyRequestsException($serializer->deserialize($body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if (is_null($contentType) === false && (503 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\GetPostcodeServiceUnavailableException($serializer->deserialize($body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
    }
    public function getAuthenticationScopes(): array
    {
        return ['bearerAuth'];
    }
}