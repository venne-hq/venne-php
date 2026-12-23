<?php

namespace Venne\OpenAPI\Model;

class DigitalIdStep
{
    /**
     * Always `"DIGITAL_ID"`.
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
     * Why an eVisa couldn't be checked. Left out otherwise.
     * 
     * | Value | Meaning |
     * |---|---|
     * | `SHARE_CODE_LOCKED` | The share code is locked after too many tries. |
     * | `SERVICE_UNAVAILABLE` | The Home Office service couldn't be reached. |
     *
     * @var string
     */
    public string $reason;
    /**
     * A digital ID's files, as artefact IDs. An eVisa has its document and the holder's photo.
     *
     * @var DigitalIdFiles
     */
    public DigitalIdFiles $files;
    /**
     * What was read from a digital ID. Fields a provider doesn't return are `null`.
     *
     * @var DigitalIdDocument
     */
    public DigitalIdDocument $document;
    /**
     * Checks on a digital ID. Each is left out when it doesn't apply.
     *
     * @var DigitalIdStepChecks
     */
    public DigitalIdStepChecks $checks;
}