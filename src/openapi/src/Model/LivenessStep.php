<?php

namespace Venne\OpenAPI\Model;

class LivenessStep
{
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
     * When the scan was taken, in ISO 8601. `null` until it is.
     *
     * @var string|null
     */
    public ?string $takenAt;
    /**
     * The scan's artefact ID, prefixed with `art_`, or `null` until it's taken.
     *
     * @var string|null
     */
    public ?string $file;
    /**
     * Checks on the liveness scan.
     *
     * @var LivenessChecks
     */
    public LivenessChecks $checks;
}