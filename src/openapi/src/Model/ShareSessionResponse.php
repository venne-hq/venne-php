<?php

namespace Venne\OpenAPI\Model;

class ShareSessionResponse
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
     * The link to the verification session's results page. Anyone with it can open the page until `expires_at`.
     *
     * @var string
     */
    protected $url;
    /**
     * How long the link works, in seconds.
     *
     * @var float
     */
    protected $expiresIn;
    /**
     * Time at which the link stops working, in ISO 8601.
     *
     * @var string
     */
    protected $expiresAt;
    /**
     * The link to the verification session's results page. Anyone with it can open the page until `expires_at`.
     *
     * @return string
     */
    public function getUrl(): string
    {
        return $this->url;
    }
    /**
     * The link to the verification session's results page. Anyone with it can open the page until `expires_at`.
     *
     * @param string $url
     *
     * @return self
     */
    public function setUrl(string $url): self
    {
        $this->initialized['url'] = true;
        $this->url = $url;
        return $this;
    }
    /**
     * How long the link works, in seconds.
     *
     * @return float
     */
    public function getExpiresIn(): float
    {
        return $this->expiresIn;
    }
    /**
     * How long the link works, in seconds.
     *
     * @param float $expiresIn
     *
     * @return self
     */
    public function setExpiresIn(float $expiresIn): self
    {
        $this->initialized['expiresIn'] = true;
        $this->expiresIn = $expiresIn;
        return $this;
    }
    /**
     * Time at which the link stops working, in ISO 8601.
     *
     * @return string
     */
    public function getExpiresAt(): string
    {
        return $this->expiresAt;
    }
    /**
     * Time at which the link stops working, in ISO 8601.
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