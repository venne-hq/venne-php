<?php

namespace Venne\OpenAPI\Model;

class DigitalIdAddressStep
{
    /**
     * Always `"DIGITAL_ID"`.
     *
     * @var string
     */
    public string $type;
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
     * Time at which the person submitted the step, in ISO 8601.
     *
     * @var string
     */
    public string $submittedAt;
    /**
     * @var SessionAddress|null
     */
    public ?SessionAddress $address;
}