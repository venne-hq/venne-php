<?php

namespace Venne\OpenAPI\Model;

class OfficialRecordsCheckResult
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
     * | Value | Meaning |
     * |---|---|
     * | `NO_IDENTITY_MATCH` | No record matches the person's name and date of birth. |
     * | `NO_RESIDENCY_MATCH` | No record places the person at the address. |
     * | `PARTIAL_ADDRESS_MATCH` | A record matches part of the address. |
     * | `WEAK_IDENTITY_WITH_FULL_ADDRESS` | The address matches, but the match on the person is weak. |
     * | `DOB_NOT_MATCHED` | The name matches a record, but the date of birth doesn't. |
     * | `DOB_FUZZY_MATCH` | The date of birth nearly matches. |
     * | `NO_DOB_DATA` | The matching record has no date of birth. |
     *
     * @var string
     */
    protected $reason;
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
     * | Value | Meaning |
     * |---|---|
     * | `NO_IDENTITY_MATCH` | No record matches the person's name and date of birth. |
     * | `NO_RESIDENCY_MATCH` | No record places the person at the address. |
     * | `PARTIAL_ADDRESS_MATCH` | A record matches part of the address. |
     * | `WEAK_IDENTITY_WITH_FULL_ADDRESS` | The address matches, but the match on the person is weak. |
     * | `DOB_NOT_MATCHED` | The name matches a record, but the date of birth doesn't. |
     * | `DOB_FUZZY_MATCH` | The date of birth nearly matches. |
     * | `NO_DOB_DATA` | The matching record has no date of birth. |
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
    | `NO_IDENTITY_MATCH` | No record matches the person's name and date of birth. |
    | `NO_RESIDENCY_MATCH` | No record places the person at the address. |
    | `PARTIAL_ADDRESS_MATCH` | A record matches part of the address. |
    | `WEAK_IDENTITY_WITH_FULL_ADDRESS` | The address matches, but the match on the person is weak. |
    | `DOB_NOT_MATCHED` | The name matches a record, but the date of birth doesn't. |
    | `DOB_FUZZY_MATCH` | The date of birth nearly matches. |
    | `NO_DOB_DATA` | The matching record has no date of birth. |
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