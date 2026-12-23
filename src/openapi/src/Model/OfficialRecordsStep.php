<?php

namespace Venne\OpenAPI\Model;

class OfficialRecordsStep
{
    /**
     * Always `"OFFICIAL_RECORDS"`.
     *
     * @var string
     */
    public string $type;
    /**
     * | Value | Meaning |
     * |---|---|
     * | `PASS` | The step passed. |
     * | `FAIL` | The step failed. |
     * | `IN_PROGRESS` | The person hasn't finished the step. |
     *
     * @var string
     */
    public string $state;
    /**
     * Time at which the person submitted the step, in ISO 8601.
     *
     * @var string
     */
    public string $submittedAt;
    /**
     * Checks on the person's identity and address in official records.
     *
     * @var OfficialRecordsChecks
     */
    public OfficialRecordsChecks $checks;
}