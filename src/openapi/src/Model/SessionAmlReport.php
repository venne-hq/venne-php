<?php

namespace Venne\OpenAPI\Model;

class SessionAmlReport
{
    /**
     * | Value | Meaning |
     * |---|---|
     * | `PASS` | No match at or above `threshold`. |
     * | `FAIL` | A match at or above `threshold`. |
     * | `NOT_PERFORMED` | The search couldn't run. |
     *
     * @var string
     */
    public string $state;
    /**
     * The match score, from 0 to 100, at or above which an entry fails.
     *
     * @var float|null
     */
    public ?float $threshold;
    /**
     * @var list<SessionAmlMatch>
     */
    public array $matches;
    /**
     * Each AML check.
     *
     * @var SessionAmlChecks
     */
    public SessionAmlChecks $checks;
}