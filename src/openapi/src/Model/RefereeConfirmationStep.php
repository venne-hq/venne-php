<?php

namespace Venne\OpenAPI\Model;

class RefereeConfirmationStep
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
     * | `PASS` | The step passed. |
     * | `FAIL` | The step failed. |
     * | `IN_PROGRESS` | The person hasn't finished the step. |
     *
     * @var string
     */
    protected $state;
    /**
     * Why they didn't vouch.
     * 
     * | Value | Meaning |
     * |---|---|
     * | `DOES_NOT_KNOW_PERSON` | The referee doesn't know the person. |
     * | `DETAILS_INCORRECT` | The person's details are wrong. |
     * | `DECLINED_TO_VOUCH` | The referee chose not to vouch. |
     *
     * @var string
     */
    protected $reason;
    /**
     * | Value | Meaning |
     * |---|---|
     * | `PASS` | The step passed. |
     * | `FAIL` | The step failed. |
     * | `IN_PROGRESS` | The person hasn't finished the step. |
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
    | `PASS` | The step passed. |
    | `FAIL` | The step failed. |
    | `IN_PROGRESS` | The person hasn't finished the step. |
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
     * Why they didn't vouch.
     * 
     * | Value | Meaning |
     * |---|---|
     * | `DOES_NOT_KNOW_PERSON` | The referee doesn't know the person. |
     * | `DETAILS_INCORRECT` | The person's details are wrong. |
     * | `DECLINED_TO_VOUCH` | The referee chose not to vouch. |
     *
     * @return string
     */
    public function getReason(): string
    {
        return $this->reason;
    }
    /**
    * Why they didn't vouch.
    
    | Value | Meaning |
    |---|---|
    | `DOES_NOT_KNOW_PERSON` | The referee doesn't know the person. |
    | `DETAILS_INCORRECT` | The person's details are wrong. |
    | `DECLINED_TO_VOUCH` | The referee chose not to vouch. |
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