<?php

namespace Venne\OpenAPI\Model;

class RiskCheckOfficialRecordsReport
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
     * | Value | Meaning |
     * |---|---|
     * | `PASS` | The records match. |
     * | `PARTIAL` | The records match in part. `reason` says how. |
     * | `INCONCLUSIVE` | No matching record was found. |
     * | `NOT_PERFORMED` | The check couldn't run. |
     *
     * @var string
     */
    protected $state;
    /**
     * Each official records check.
     *
     * @var RiskCheckOfficialRecordsChecks
     */
    protected $checks;
    /**
     * | Value | Meaning |
     * |---|---|
     * | `PASS` | The records match. |
     * | `PARTIAL` | The records match in part. `reason` says how. |
     * | `INCONCLUSIVE` | No matching record was found. |
     * | `NOT_PERFORMED` | The check couldn't run. |
     *
     * @return string
     */
    public function getState(): string
    {
        return $this->state;
    }
    /**
    * | Value | Meaning |
    |---|---|
    | `PASS` | The records match. |
    | `PARTIAL` | The records match in part. `reason` says how. |
    | `INCONCLUSIVE` | No matching record was found. |
    | `NOT_PERFORMED` | The check couldn't run. |
    *
    * @param string $state
    *
    * @return self
    */
    public function setState(string $state): self
    {
        $this->initialized['state'] = true;
        $this->state = $state;
        return $this;
    }
    /**
     * Each official records check.
     *
     * @return RiskCheckOfficialRecordsChecks
     */
    public function getChecks(): RiskCheckOfficialRecordsChecks
    {
        return $this->checks;
    }
    /**
     * Each official records check.
     *
     * @param RiskCheckOfficialRecordsChecks $checks
     *
     * @return self
     */
    public function setChecks(RiskCheckOfficialRecordsChecks $checks): self
    {
        $this->initialized['checks'] = true;
        $this->checks = $checks;
        return $this;
    }
}