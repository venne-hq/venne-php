<?php

namespace Venne\OpenAPI\Model;

class ReviewSessionRequest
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
     * | `APPROVED` | Your team approved the session. |
     * | `REJECTED` | Your team rejected the session. |
     *
     * @var string
     */
    protected $outcome;
    /**
     * | Value | Meaning |
     * |---|---|
     * | `APPROVED` | Your team approved the session. |
     * | `REJECTED` | Your team rejected the session. |
     *
     * @return string
     */
    public function getOutcome(): string
    {
        return $this->outcome;
    }
    /**
    * | Value | Meaning |
    |---|---|
    | `APPROVED` | Your team approved the session. |
    | `REJECTED` | Your team rejected the session. |
    *
    * @param string $outcome
    *
    * @return self
    */
    public function setOutcome(string $outcome): self
    {
        $this->initialized['outcome'] = true;
        $this->outcome = $outcome;
        return $this;
    }
}