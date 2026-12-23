<?php

namespace Venne\OpenAPI\Model;

class SessionAmlChecks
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
     * One AML check.
     *
     * @var SessionAmlCheck
     */
    protected $amlSanctionsCheck;
    /**
     * One AML check.
     *
     * @return SessionAmlCheck
     */
    public function getAmlSanctionsCheck(): SessionAmlCheck
    {
        return $this->amlSanctionsCheck;
    }
    /**
     * One AML check.
     *
     * @param SessionAmlCheck $amlSanctionsCheck
     *
     * @return self
     */
    public function setAmlSanctionsCheck(SessionAmlCheck $amlSanctionsCheck): self
    {
        $this->initialized['amlSanctionsCheck'] = true;
        $this->amlSanctionsCheck = $amlSanctionsCheck;
        return $this;
    }
}