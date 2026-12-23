<?php

namespace Venne\OpenAPI\Model;

class DocumentRecognisedCheck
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
     * | `EDGES_NOT_VISIBLE` | The document's edges weren't in the photo. |
     * | `LOW_CONFIDENCE` | It didn't look enough like the document type. |
     *
     * @var string
     */
    public string $reason;
}