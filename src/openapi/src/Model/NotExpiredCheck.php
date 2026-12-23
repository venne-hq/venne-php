<?php

namespace Venne\OpenAPI\Model;

class NotExpiredCheck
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
     * | `PASS` | The check passed. |
     * | `FAIL` | The check failed. `reason` says how, when it could fail more than one way. |
     * | `INCONCLUSIVE` | What the check needs couldn't be read. `reason` says why, when it isn't that. |
     * | `NOT_PERFORMED` | The check didn't run. |
     *
     * @var string
     */
    protected $state;
    /**
     * How confident the check was, from 0 to 100. Present on checks that score.
     *
     * @var float|null
     */
    protected $score;
    /**
     * | Value | Meaning |
     * |---|---|
     * | `EXPIRED` | The document has expired. |
     * | `EXPIRED_BEYOND_GRACE_PERIOD` | It expired longer ago than the flow allows. |
     * | `NO_EXPIRY_DATE` | Inconclusive, as the document shows no expiry date. |
     * | `UNRECOGNISED_STATUS` | Inconclusive, as an eVisa's status couldn't be read. |
     *
     * @var string
     */
    protected $reason;
    /**
     * | Value | Meaning |
     * |---|---|
     * | `PASS` | The check passed. |
     * | `FAIL` | The check failed. `reason` says how, when it could fail more than one way. |
     * | `INCONCLUSIVE` | What the check needs couldn't be read. `reason` says why, when it isn't that. |
     * | `NOT_PERFORMED` | The check didn't run. |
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
    | `PASS` | The check passed. |
    | `FAIL` | The check failed. `reason` says how, when it could fail more than one way. |
    | `INCONCLUSIVE` | What the check needs couldn't be read. `reason` says why, when it isn't that. |
    | `NOT_PERFORMED` | The check didn't run. |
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
     * How confident the check was, from 0 to 100. Present on checks that score.
     *
     * @return float|null
     */
    public function getScore(): ?float
    {
        return $this->score;
    }
    /**
     * How confident the check was, from 0 to 100. Present on checks that score.
     *
     * @param float|null $score
     *
     * @return self
     */
    public function setScore(?float $score): self
    {
        $this->initialized['score'] = true;
        $this->score = $score;
        return $this;
    }
    /**
     * | Value | Meaning |
     * |---|---|
     * | `EXPIRED` | The document has expired. |
     * | `EXPIRED_BEYOND_GRACE_PERIOD` | It expired longer ago than the flow allows. |
     * | `NO_EXPIRY_DATE` | Inconclusive, as the document shows no expiry date. |
     * | `UNRECOGNISED_STATUS` | Inconclusive, as an eVisa's status couldn't be read. |
     *
     * @return string
     */
    public function getReason(): string
    {
        return $this->reason;
    }
    /**
    * | Value | Meaning |
    |---|---|
    | `EXPIRED` | The document has expired. |
    | `EXPIRED_BEYOND_GRACE_PERIOD` | It expired longer ago than the flow allows. |
    | `NO_EXPIRY_DATE` | Inconclusive, as the document shows no expiry date. |
    | `UNRECOGNISED_STATUS` | Inconclusive, as an eVisa's status couldn't be read. |
    *
    * @param string $reason
    *
    * @return self
    */
    public function setReason(string $reason): self
    {
        $this->initialized['reason'] = true;
        $this->reason = $reason;
        return $this;
    }
}