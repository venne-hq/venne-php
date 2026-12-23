<?php

namespace Venne\OpenAPI\Model;

class RefereeConfirmationStep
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
     * Why they didn't vouch.
     * 
     * | Value | Meaning |
     * |---|---|
     * | `DOES_NOT_KNOW_PERSON` | The referee doesn't know the person. |
     * | `DETAILS_INCORRECT` | The person's details are wrong. |
     * | `DECLINED_TO_VOUCH` | The referee chose not to vouch. |
     *
     * @var string
     */
    public string $reason;
}