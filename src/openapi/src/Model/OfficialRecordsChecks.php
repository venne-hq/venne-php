<?php

namespace Venne\OpenAPI\Model;

class OfficialRecordsChecks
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
     * One official records check.
     *
     * @var OfficialRecordsStepCheck
     */
    protected $identityMatch;
    /**
     * One official records check.
     *
     * @var OfficialRecordsStepCheck
     */
    protected $residencyMatch;
    /**
     * One official records check.
     *
     * @return OfficialRecordsStepCheck
     */
    public function getIdentityMatch(): OfficialRecordsStepCheck
    {
        return $this->identityMatch;
    }
    /**
     * One official records check.
     *
     * @param OfficialRecordsStepCheck $identityMatch
     *
     * @return self
     */
    public function setIdentityMatch(OfficialRecordsStepCheck $identityMatch): self
    {
        $this->initialized['identityMatch'] = true;
        $this->identityMatch = $identityMatch;
        return $this;
    }
    /**
     * One official records check.
     *
     * @return OfficialRecordsStepCheck
     */
    public function getResidencyMatch(): OfficialRecordsStepCheck
    {
        return $this->residencyMatch;
    }
    /**
     * One official records check.
     *
     * @param OfficialRecordsStepCheck $residencyMatch
     *
     * @return self
     */
    public function setResidencyMatch(OfficialRecordsStepCheck $residencyMatch): self
    {
        $this->initialized['residencyMatch'] = true;
        $this->residencyMatch = $residencyMatch;
        return $this;
    }
}