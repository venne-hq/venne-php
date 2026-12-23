<?php

namespace Venne\OpenAPI\Model;

class SessionOnlineFootprintReport
{
    /**
     * | Value | Meaning |
     * |---|---|
     * | `PASS` | Every score is at or above the threshold. |
     * | `FAIL` | A score is below it. |
     * | `PARTIAL` | One score passed and the other couldn't run. |
     * | `NOT_PERFORMED` | No score could run. |
     *
     * @var string
     */
    public string $state;
    /**
     * Each online footprint score. Left out when the session had no email address or phone number.
     *
     * @var SessionOnlineFootprintChecks
     */
    public SessionOnlineFootprintChecks $checks;
}