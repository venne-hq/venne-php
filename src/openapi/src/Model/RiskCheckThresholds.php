<?php

namespace Venne\OpenAPI\Model;

class RiskCheckThresholds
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
     * The match confidence, from 0 to 100, at or above which an entry on a list failed `AML`.
     *
     * @var float
     */
    protected $aml;
    /**
     * The match confidence, from 0 to 100, at or above which an entry on a list failed `AML`.
     *
     * @return float
     */
    public function getAml(): float
    {
        return $this->aml;
    }
    /**
     * The match confidence, from 0 to 100, at or above which an entry on a list failed `AML`.
     *
     * @param float $aml
     *
     * @return self
     */
    public function setAml(float $aml): self
    {
        $this->initialized['aml'] = true;
        $this->aml = $aml;
        return $this;
    }
}