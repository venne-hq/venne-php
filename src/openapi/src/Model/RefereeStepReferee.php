<?php

namespace Venne\OpenAPI\Model;

use Venne\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Venne\OpenAPI\Runtime\AdditionalPropertiesInterface;
class RefereeStepReferee implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var array
     */
    protected $initialized = [];
    public function isInitialized($property): bool
    {
        return array_key_exists($property, $this->initialized);
    }
    /**
     * The session's status, or `VOUCH_COMPLETED` once the referee has answered.
     *
     * @var string
     */
    protected $status;
    /**
     * A person's details. Each is `null` when it wasn't collected.
     *
     * @var SessionPersonDetails
     */
    protected $requestedDetails;
    /**
     * A person's details. Each is `null` when it wasn't collected.
     *
     * @var SessionPersonDetails
     */
    protected $verifiedOutputs;
    /**
     * What the referee did in their own session.
     *
     * @var RefereeSessionChecks
     */
    protected $checks;
    /**
     * The fraud, sanctions and online footprint signals found for the person.
     *
     * @var SessionRisk
     */
    protected $risk;
    /**
     * The session's status, or `VOUCH_COMPLETED` once the referee has answered.
     *
     * @return string
     */
    public function getStatus(): string
    {
        return $this->status;
    }
    /**
     * The session's status, or `VOUCH_COMPLETED` once the referee has answered.
     *
     * @param string $status
     *
     * @return self
     */
    public function setStatus(string $status): self
    {
        $this->initialized['status'] = true;
        $this->status = $status;
        return $this;
    }
    /**
     * A person's details. Each is `null` when it wasn't collected.
     *
     * @return SessionPersonDetails
     */
    public function getRequestedDetails(): SessionPersonDetails
    {
        return $this->requestedDetails;
    }
    /**
     * A person's details. Each is `null` when it wasn't collected.
     *
     * @param SessionPersonDetails $requestedDetails
     *
     * @return self
     */
    public function setRequestedDetails(SessionPersonDetails $requestedDetails): self
    {
        $this->initialized['requestedDetails'] = true;
        $this->requestedDetails = $requestedDetails;
        return $this;
    }
    /**
     * A person's details. Each is `null` when it wasn't collected.
     *
     * @return SessionPersonDetails
     */
    public function getVerifiedOutputs(): SessionPersonDetails
    {
        return $this->verifiedOutputs;
    }
    /**
     * A person's details. Each is `null` when it wasn't collected.
     *
     * @param SessionPersonDetails $verifiedOutputs
     *
     * @return self
     */
    public function setVerifiedOutputs(SessionPersonDetails $verifiedOutputs): self
    {
        $this->initialized['verifiedOutputs'] = true;
        $this->verifiedOutputs = $verifiedOutputs;
        return $this;
    }
    /**
     * What the referee did in their own session.
     *
     * @return RefereeSessionChecks
     */
    public function getChecks(): RefereeSessionChecks
    {
        return $this->checks;
    }
    /**
     * What the referee did in their own session.
     *
     * @param RefereeSessionChecks $checks
     *
     * @return self
     */
    public function setChecks(RefereeSessionChecks $checks): self
    {
        $this->initialized['checks'] = true;
        $this->checks = $checks;
        return $this;
    }
    /**
     * The fraud, sanctions and online footprint signals found for the person.
     *
     * @return SessionRisk
     */
    public function getRisk(): SessionRisk
    {
        return $this->risk;
    }
    /**
     * The fraud, sanctions and online footprint signals found for the person.
     *
     * @param SessionRisk $risk
     *
     * @return self
     */
    public function setRisk(SessionRisk $risk): self
    {
        $this->initialized['risk'] = true;
        $this->risk = $risk;
        return $this;
    }
    public function definedProperties(): array
    {
        return ['status' => ['status', 'getStatus', 'setStatus'], 'requestedDetails' => ['requested_details', 'getRequestedDetails', 'setRequestedDetails'], 'verifiedOutputs' => ['verified_outputs', 'getVerifiedOutputs', 'setVerifiedOutputs'], 'checks' => ['checks', 'getChecks', 'setChecks'], 'risk' => ['risk', 'getRisk', 'setRisk']];
    }
}