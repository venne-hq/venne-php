<?php

namespace Venne\OpenAPI\Model;

class OfficialRecordsStepCheck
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
     * | `PARTIAL` | They match in part. `reason` says how. |
     * | `INCONCLUSIVE` | No matching record was found. |
     * | `NOT_PERFORMED` | The check couldn't run. |
     *
     * @var string
     */
    protected $state;
    /**
     * | Value | Meaning |
     * |---|---|
     * | `DATE_OF_BIRTH_DIFFERS` | Identity only. |
     * | `DATE_OF_BIRTH_CLOSE` | Identity only. |
     * | `NO_DATE_OF_BIRTH_ON_RECORD` | Identity only. |
     * | `PARTIAL_ADDRESS` | Residency only. |
     * | `WEAK_IDENTITY` | Residency only. |
     *
     * @var string
     */
    protected $reason;
    /**
     * | Value | Meaning |
     * |---|---|
     * | `PASS` | The records match. |
     * | `PARTIAL` | They match in part. `reason` says how. |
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
    | `PARTIAL` | They match in part. `reason` says how. |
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
     * | Value | Meaning |
     * |---|---|
     * | `DATE_OF_BIRTH_DIFFERS` | Identity only. |
     * | `DATE_OF_BIRTH_CLOSE` | Identity only. |
     * | `NO_DATE_OF_BIRTH_ON_RECORD` | Identity only. |
     * | `PARTIAL_ADDRESS` | Residency only. |
     * | `WEAK_IDENTITY` | Residency only. |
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
    | `DATE_OF_BIRTH_DIFFERS` | Identity only. |
    | `DATE_OF_BIRTH_CLOSE` | Identity only. |
    | `NO_DATE_OF_BIRTH_ON_RECORD` | Identity only. |
    | `PARTIAL_ADDRESS` | Residency only. |
    | `WEAK_IDENTITY` | Residency only. |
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