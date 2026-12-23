<?php

namespace Venne\OpenAPI\Model;

class SessionRisk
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
     * What raised the person's risk. New signals may be added.
     *
     * @var list<string>
     */
    protected $fraudSignals;
    /**
     * What lowered it. New signals may be added.
     *
     * @var list<string>
     */
    protected $trustSignals;
    /**
     * `null` when the flow doesn't screen for AML.
     *
     * @var SessionRiskAml|null
     */
    protected $aml;
    /**
     * `null` when the flow doesn't check the online footprint.
     *
     * @var SessionRiskOnlineFootprint|null
     */
    protected $onlineFootprint;
    /**
     * What raised the person's risk. New signals may be added.
     *
     * @return list<string>
     */
    public function getFraudSignals(): array
    {
        return $this->fraudSignals;
    }
    /**
     * What raised the person's risk. New signals may be added.
     *
     * @param list<string> $fraudSignals
     *
     * @return self
     */
    public function setFraudSignals(array $fraudSignals): self
    {
        $this->initialized['fraudSignals'] = true;
        $this->fraudSignals = $fraudSignals;
        return $this;
    }
    /**
     * What lowered it. New signals may be added.
     *
     * @return list<string>
     */
    public function getTrustSignals(): array
    {
        return $this->trustSignals;
    }
    /**
     * What lowered it. New signals may be added.
     *
     * @param list<string> $trustSignals
     *
     * @return self
     */
    public function setTrustSignals(array $trustSignals): self
    {
        $this->initialized['trustSignals'] = true;
        $this->trustSignals = $trustSignals;
        return $this;
    }
    /**
     * `null` when the flow doesn't screen for AML.
     *
     * @return SessionRiskAml|null
     */
    public function getAml(): ?SessionRiskAml
    {
        return $this->aml;
    }
    /**
     * `null` when the flow doesn't screen for AML.
     *
     * @param SessionRiskAml|null $aml
     *
     * @return self
     */
    public function setAml(?SessionRiskAml $aml): self
    {
        $this->initialized['aml'] = true;
        $this->aml = $aml;
        return $this;
    }
    /**
     * `null` when the flow doesn't check the online footprint.
     *
     * @return SessionRiskOnlineFootprint|null
     */
    public function getOnlineFootprint(): ?SessionRiskOnlineFootprint
    {
        return $this->onlineFootprint;
    }
    /**
     * `null` when the flow doesn't check the online footprint.
     *
     * @param SessionRiskOnlineFootprint|null $onlineFootprint
     *
     * @return self
     */
    public function setOnlineFootprint(?SessionRiskOnlineFootprint $onlineFootprint): self
    {
        $this->initialized['onlineFootprint'] = true;
        $this->onlineFootprint = $onlineFootprint;
        return $this;
    }
}