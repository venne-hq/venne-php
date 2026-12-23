<?php

namespace Venne\OpenAPI\Model;

class OfficialRecordsCheckResult
{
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
    public string $state;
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
    public string $reason;
}