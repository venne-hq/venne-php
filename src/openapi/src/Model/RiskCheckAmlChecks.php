<?php

namespace Venne\OpenAPI\Model;

class RiskCheckAmlChecks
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
     * The result of the AML check.
     *
     * @var AmlCheckResult
     */
    protected $aMLSANCTIONSCHECK;
    /**
     * The result of the AML check.
     *
     * @return AmlCheckResult
     */
    public function getAMLSANCTIONSCHECK(): AmlCheckResult
    {
        return $this->aMLSANCTIONSCHECK;
    }
    /**
     * The result of the AML check.
     *
     * @param AmlCheckResult $aMLSANCTIONSCHECK
     *
     * @return self
     */
    public function setAMLSANCTIONSCHECK(AmlCheckResult $aMLSANCTIONSCHECK): self
    {
        $this->initialized['aMLSANCTIONSCHECK'] = true;
        $this->aMLSANCTIONSCHECK = $aMLSANCTIONSCHECK;
        return $this;
    }
}