<?php

namespace Venne\OpenAPI\Model;

class IssuingCountryCheck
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
     * | `NOT_ACCEPTED` | The flow doesn't accept documents from the country. |
     * | `NOT_SUPPORTED` | Documents from the country can't be checked. |
     *
     * @var string
     */
    public string $reason;
}