<?php

namespace Venne\OpenAPI\Endpoint;

class CreateRiskCheck extends \Venne\OpenAPI\Runtime\Client\BaseEndpoint implements \Venne\OpenAPI\Runtime\Client\Endpoint
{
    /**
     * Create a risk check
     *
     * Checks a person for signs of identity fraud.
     * Venne searches its fraud intelligence network for signs that the identity is stolen, synthetic or shared with other people. It also checks how long the person's email address and phone number have been in use.
     * Add `enrichments` to check more. The more you add, the more complete the details you send need to be.
     * | `enrichments` | Checks | Needs |
     * |---|---|---|
     * | `OFFICIAL_RECORDS` | Official and semi-official records from around the world, for evidence of the person's identity and address. You can use it for FCA-compliant eKYC. | An `address` |
     * | `AML` | Over [280 global databases](https://venne.tech/coverage/) of people and entities connected to financial or economic crime, including sanctions, watchlists and politically exposed people. | |
     * | `ADVERSE_MEDIA` | News coverage of wrongdoing linked to fraud or financial crime. | |
     * Returns the risk check. It always has a `risk_score` between 0 and 100 and a `recommendation` based on it, along with the trust and fraud signals behind them. A closed account can't be checked. [Reopen it](/api/v2/reopen-account) first.
     * ### A new person
     * For someone new, send their details. The risk check creates an account and returns its ID as `account_id`. Save it and send it from then on. A risk check without `account_id` always creates a new account. The account is monitored unless you send `monitoring: { enabled: false }`.
     * ### A person you've checked before
     * For someone you've checked before, send their `account_id`. The risk check uses the account's saved details, which must include a name and date of birth. To add them, use [Update an account](/api/v2/update-account). `phone`, `address` or `face_scan_id` sent with it are used for this risk check only. To change the account, use [Update an account](/api/v2/update-account).
     * ### Face scan
     * Venne compares the face with every face on the Venne network, to catch one person applying under several identities. [Upload an artefact](/api/v2/upload-artefact) as a `FACE_SCAN`, then send its ID as `face_scan_id`.
     * ### Sandbox
     * The first name picks what the checks find. The `risk_score` and `recommendation` follow from it as they would live. For a risk check by `account_id`, the account's first name is used.
     * | `first_name` | What the checks find |
     * |---|---|
     * | Ends in `+review`, such as `Emily+review` | Possible matches |
     * | Ends in `+reject` | Strong matches |
     * | Any other | Nothing |
     * @param \Venne\OpenAPI\Model\CheckRiskRequest $requestBody
     */
    public function __construct(\Venne\OpenAPI\Model\CheckRiskRequest $requestBody)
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
        return '/risk/checks';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if ($this->body instanceof \Venne\OpenAPI\Model\CheckRiskRequest) {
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
     * @throws \Venne\OpenAPI\Exception\CreateRiskCheckUnauthorizedException
     * @throws \Venne\OpenAPI\Exception\CreateRiskCheckForbiddenException
     * @throws \Venne\OpenAPI\Exception\CreateRiskCheckMethodNotAllowedException
     * @throws \Venne\OpenAPI\Exception\CreateRiskCheckConflictException
     * @throws \Venne\OpenAPI\Exception\CreateRiskCheckRequestEntityTooLargeException
     * @throws \Venne\OpenAPI\Exception\CreateRiskCheckUnprocessableEntityException
     * @throws \Venne\OpenAPI\Exception\CreateRiskCheckTooManyRequestsException
     * @throws \Venne\OpenAPI\Exception\CreateRiskCheckServiceUnavailableException
     * @throws \Venne\OpenAPI\Exception\BadResponseException
     *
     * @return \Venne\OpenAPI\Model\RiskCheckResponse
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (201 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\RiskCheckResponse', 'json');
        }
        if ($contentType !== null && (401 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\CreateRiskCheckUnauthorizedException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if ($contentType !== null && (403 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\CreateRiskCheckForbiddenException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if ($contentType !== null && (405 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\CreateRiskCheckMethodNotAllowedException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if ($contentType !== null && (409 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\CreateRiskCheckConflictException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if ($contentType !== null && (413 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\CreateRiskCheckRequestEntityTooLargeException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if ($contentType !== null && (422 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\CreateRiskCheckUnprocessableEntityException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if ($contentType !== null && (429 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\CreateRiskCheckTooManyRequestsException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
        }
        if ($contentType !== null && (503 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Venne\OpenAPI\Exception\CreateRiskCheckServiceUnavailableException($this->deserializeResponse($serializer, $body, 'Venne\OpenAPI\Model\HttpErrorBody', 'json'), $response);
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