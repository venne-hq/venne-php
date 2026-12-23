<?php

namespace Venne\OpenAPI\Model;

class RiskCheckAmlReport
{
    /**
     * | Value | Meaning |
     * |---|---|
     * | `PASS` | No match at or above the `aml` threshold. |
     * | `FAIL` | A match at or above the `aml` threshold. |
     * | `NOT_PERFORMED` | The search couldn't run. |
     *
     * @var string
     */
    public string $state;
    /**
     * Each AML check.
     *
     * @var RiskCheckAmlChecks
     */
    public RiskCheckAmlChecks $checks;
}