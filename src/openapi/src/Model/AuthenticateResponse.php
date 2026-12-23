<?php

namespace Venne\OpenAPI\Model;

class AuthenticateResponse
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
     * The access token. Send it in the `Authorization` header, as `Bearer <access_token>`.
     *
     * @var string
     */
    protected $accessToken;
    /**
     * Number of seconds until the token expires.
     *
     * @var int
     */
    protected $expiresIn;
    /**
     * Time at which the token expires, in ISO 8601.
     *
     * @var string
     */
    protected $expiresAt;
    /**
     * The access token. Send it in the `Authorization` header, as `Bearer <access_token>`.
     *
     * @return string
     */
    public function getAccessToken(): string
    {
        return $this->accessToken;
    }
    /**
     * The access token. Send it in the `Authorization` header, as `Bearer <access_token>`.
     *
     * @param string $accessToken
     *
     * @return self
     */
    public function setAccessToken(string $accessToken): self
    {
        $this->initialized['accessToken'] = true;
        $this->accessToken = $accessToken;
        return $this;
    }
    /**
     * Number of seconds until the token expires.
     *
     * @return int
     */
    public function getExpiresIn(): int
    {
        return $this->expiresIn;
    }
    /**
     * Number of seconds until the token expires.
     *
     * @param int $expiresIn
     *
     * @return self
     */
    public function setExpiresIn(int $expiresIn): self
    {
        $this->initialized['expiresIn'] = true;
        $this->expiresIn = $expiresIn;
        return $this;
    }
    /**
     * Time at which the token expires, in ISO 8601.
     *
     * @return string
     */
    public function getExpiresAt(): string
    {
        return $this->expiresAt;
    }
    /**
     * Time at which the token expires, in ISO 8601.
     *
     * @param string $expiresAt
     *
     * @return self
     */
    public function setExpiresAt(string $expiresAt): self
    {
        $this->initialized['expiresAt'] = true;
        $this->expiresAt = $expiresAt;
        return $this;
    }
}