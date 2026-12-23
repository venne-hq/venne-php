<?php

namespace Venne\OpenAPI\Model;

use Venne\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Venne\OpenAPI\Runtime\AdditionalPropertiesInterface;
class SessionRiskOnlineFootprint implements AdditionalPropertiesInterface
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
     * | Value | Meaning |
     * |---|---|
     * | `PASS` | Every score is at or above the threshold. |
     * | `FAIL` | A score is below it. |
     * | `PARTIAL` | One score passed and the other couldn't run. |
     * | `NOT_PERFORMED` | No score could run. |
     *
     * @var string
     */
    protected $state;
    /**
     * Each online footprint score. Left out when the session had no email address or phone number.
     *
     * @var SessionOnlineFootprintChecks
     */
    protected $checks;
    /**
     * | Value | Meaning |
     * |---|---|
     * | `PASS` | Every score is at or above the threshold. |
     * | `FAIL` | A score is below it. |
     * | `PARTIAL` | One score passed and the other couldn't run. |
     * | `NOT_PERFORMED` | No score could run. |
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
    | `PASS` | Every score is at or above the threshold. |
    | `FAIL` | A score is below it. |
    | `PARTIAL` | One score passed and the other couldn't run. |
    | `NOT_PERFORMED` | No score could run. |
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
     * Each online footprint score. Left out when the session had no email address or phone number.
     *
     * @return SessionOnlineFootprintChecks
     */
    public function getChecks(): SessionOnlineFootprintChecks
    {
        return $this->checks;
    }
    /**
     * Each online footprint score. Left out when the session had no email address or phone number.
     *
     * @param SessionOnlineFootprintChecks $checks
     *
     * @return self
     */
    public function setChecks(SessionOnlineFootprintChecks $checks): self
    {
        $this->initialized['checks'] = true;
        $this->checks = $checks;
        return $this;
    }
    public function definedProperties(): array
    {
        return ['state' => ['state', 'getState', 'setState'], 'checks' => ['checks', 'getChecks', 'setChecks']];
    }
}