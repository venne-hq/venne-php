<?php

namespace Venne\OpenAPI\Model;

class NotSampleCheck
{
    /**
     * | Value | Meaning |
     * |---|---|
     * | `PASS` | The check passed. |
     * | `FAIL` | The check failed. `reason` says how, when it could fail more than one way. |
     * | `INCONCLUSIVE` | What the check needs couldn't be read. `reason` says why, when it isn't that. |
     * | `NOT_PERFORMED` | The check didn't run. |
     *
     * @var string
     */
    public string $state;
    /**
     * How confident the check was, from 0 to 100. Present on checks that score.
     *
     * @var float|null
     */
    public ?float $score;
    /**
     * | Value | Meaning |
     * |---|---|
     * | `WATERMARK` | The document has a specimen watermark. |
     * | `SAMPLE_NAME` | The document shows a specimen name. |
     * | `SAMPLE_NUMBER` | The document shows a specimen document number. |
     * | `SAMPLE_MRZ` | The document's MRZ is a specimen's. |
     *
     * @var string
     */
    public string $reason;
}