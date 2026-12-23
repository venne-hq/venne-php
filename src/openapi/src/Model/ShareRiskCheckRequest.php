<?php

namespace Venne\OpenAPI\Model;

class ShareRiskCheckRequest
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
     * How long the link works, in seconds, from 1 to 600.
     *
     * @var float
     */
    protected $expiresIn = 180;
    /**
     * How long the link works, in seconds, from 1 to 600.
     *
     * @return float
     */
    public function getExpiresIn(): float
    {
        return $this->expiresIn;
    }
    /**
     * How long the link works, in seconds, from 1 to 600.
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
}