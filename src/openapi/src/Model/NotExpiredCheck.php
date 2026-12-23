<?php

namespace Venne\OpenAPI\Model;

class NotExpiredCheck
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
     * | `EXPIRED` | The document has expired. |
     * | `EXPIRED_BEYOND_GRACE_PERIOD` | It expired longer ago than the flow allows. |
     * | `NO_EXPIRY_DATE` | Inconclusive, as the document shows no expiry date. |
     * | `UNRECOGNISED_STATUS` | Inconclusive, as an eVisa's status couldn't be read. |
     *
     * @var string
     */
    public string $reason;
}