<?php

namespace Venne\OpenAPI\Model;

class OfficialRecordsStepCheck
{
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
    public string $state;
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
    public string $reason;
}