<?php

namespace Venne\OpenAPI\Model;

class RiskCheckOfficialRecordsReport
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
     * Each official records check.
     *
     * @var RiskCheckOfficialRecordsChecks
     */
    public RiskCheckOfficialRecordsChecks $checks;
}