<?php

namespace Venne\OpenAPI\Model;

class RiskCheckAmlReport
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
     * | `PASS` | No match at or above the `aml` threshold. |
     * | `FAIL` | A match at or above the `aml` threshold. |
     * | `NOT_PERFORMED` | The search couldn't run. |
     *
     * @var string
     */
    protected $state;
    /**
     * Each AML check.
     *
     * @var RiskCheckAmlChecks
     */
    protected $checks;
    /**
     * | Value | Meaning |
     * |---|---|
     * | `PASS` | No match at or above the `aml` threshold. |
     * | `FAIL` | A match at or above the `aml` threshold. |
     * | `NOT_PERFORMED` | The search couldn't run. |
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
    | `PASS` | No match at or above the `aml` threshold. |
    | `FAIL` | A match at or above the `aml` threshold. |
    | `NOT_PERFORMED` | The search couldn't run. |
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
     * Each AML check.
     *
     * @return RiskCheckAmlChecks
     */
    public function getChecks(): RiskCheckAmlChecks
    {
        return $this->checks;
    }
    /**
     * Each AML check.
     *
     * @param RiskCheckAmlChecks $checks
     *
     * @return self
     */
    public function setChecks(RiskCheckAmlChecks $checks): self
    {
        $this->initialized['checks'] = true;
        $this->checks = $checks;
        return $this;
    }
}