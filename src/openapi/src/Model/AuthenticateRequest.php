<?php

namespace Venne\OpenAPI\Model;

class AuthenticateRequest
{
    /**
     * @var array
     */
    protected $initialized = [];
    public function isInitialized($property): bool
    {
        return array_key_exists($property, $this->initialized);
    }
    /**
     * Your client ID, from API integration in the dashboard.
     *
     * @var string
     */
    protected $clientId;
    /**
     * Your secret key. A sandbox key creates a sandbox token, and a live key a live one.
     *
     * @var string
     */
    protected $clientSecret;
    /**
     * Your client ID, from API integration in the dashboard.
     *
     * @return string
     */
    public function getClientId(): string
    {
        return $this->clientId;
    }
    /**
     * Your client ID, from API integration in the dashboard.
     *
     * @param string $clientId
     *
     * @return self
     */
    public function setClientId(string $clientId): self
    {
        $this->initialized['clientId'] = true;
        $this->clientId = $clientId;
        return $this;
    }
    /**
     * Your secret key. A sandbox key creates a sandbox token, and a live key a live one.
     *
     * @return string
     */
    public function getClientSecret(): string
    {
        return $this->clientSecret;
    }
    /**
     * Your secret key. A sandbox key creates a sandbox token, and a live key a live one.
     *
     * @param string $clientSecret
     *
     * @return self
     */
    public function setClientSecret(string $clientSecret): self
    {
        $this->initialized['clientSecret'] = true;
        $this->clientSecret = $clientSecret;
        return $this;
    }
}