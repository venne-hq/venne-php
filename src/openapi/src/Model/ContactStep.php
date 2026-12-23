<?php

namespace Venne\OpenAPI\Model;

class ContactStep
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
     * @var ContactDetail|null
     */
    public ?ContactDetail $email;
    /**
     * @var ContactDetail|null
     */
    public ?ContactDetail $phone;
}