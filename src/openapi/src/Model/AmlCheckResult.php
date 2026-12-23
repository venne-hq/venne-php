<?php

namespace Venne\OpenAPI\Model;

class AmlCheckResult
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
}