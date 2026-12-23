<?php

namespace Venne\OpenAPI\Model;

class SecurityFeaturesCheck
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
     * | `FEATURE_MISSING` | An expected security feature wasn't found. |
     * | `WRONG_ISSUING_AUTHORITY` | The issuer isn't one that issues this document. |
     * | `UNEXPECTED_TEXT` | The document has text a real one wouldn't. |
     *
     * @var string
     */
    public string $reason;
}