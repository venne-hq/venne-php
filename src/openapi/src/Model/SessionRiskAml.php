<?php

namespace Venne\OpenAPI\Model;

use Venne\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Venne\OpenAPI\Runtime\AdditionalPropertiesInterface;
class SessionRiskAml implements AdditionalPropertiesInterface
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
     * | `PASS` | No match at or above `threshold`. |
     * | `FAIL` | A match at or above `threshold`. |
     * | `NOT_PERFORMED` | The search couldn't run. |
     *
     * @var string
     */
    protected $state;
    /**
     * The match score, from 0 to 100, at or above which an entry fails.
     *
     * @var float|null
     */
    protected $threshold;
    /**
     * @var list<SessionAmlMatch>
     */
    protected $matches;
    /**
     * Each AML check.
     *
     * @var SessionAmlChecks
     */
    protected $checks;
    /**
     * | Value | Meaning |
     * |---|---|
     * | `PASS` | No match at or above `threshold`. |
     * | `FAIL` | A match at or above `threshold`. |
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
    | `PASS` | No match at or above `threshold`. |
    | `FAIL` | A match at or above `threshold`. |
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
     * The match score, from 0 to 100, at or above which an entry fails.
     *
     * @return float|null
     */
    public function getThreshold(): ?float
    {
        return $this->threshold;
    }
    /**
     * The match score, from 0 to 100, at or above which an entry fails.
     *
     * @param float|null $threshold
     *
     * @return self
     */
    public function setThreshold(?float $threshold): self
    {
        $this->initialized['threshold'] = true;
        $this->threshold = $threshold;
        return $this;
    }
    /**
     * @return list<SessionAmlMatch>
     */
    public function getMatches(): array
    {
        return $this->matches;
    }
    /**
     * @param list<SessionAmlMatch> $matches
     *
     * @return self
     */
    public function setMatches(array $matches): self
    {
        $this->initialized['matches'] = true;
        $this->matches = $matches;
        return $this;
    }
    /**
     * Each AML check.
     *
     * @return SessionAmlChecks
     */
    public function getChecks(): SessionAmlChecks
    {
        return $this->checks;
    }
    /**
     * Each AML check.
     *
     * @param SessionAmlChecks $checks
     *
     * @return self
     */
    public function setChecks(SessionAmlChecks $checks): self
    {
        $this->initialized['checks'] = true;
        $this->checks = $checks;
        return $this;
    }
    public function definedProperties(): array
    {
        return ['state' => ['state', 'getState', 'setState'], 'threshold' => ['threshold', 'getThreshold', 'setThreshold'], 'matches' => ['matches', 'getMatches', 'setMatches'], 'checks' => ['checks', 'getChecks', 'setChecks']];
    }
}