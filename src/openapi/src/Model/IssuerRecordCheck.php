<?php

namespace Venne\OpenAPI\Model;

class IssuerRecordCheck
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
     * | `NOT_FOUND` | The issuer has no record of the card. |
     * | `DETAILS_DIFFER` | The issuer's record doesn't match the card. |
     *
     * @var string
     */
    public string $reason;
}