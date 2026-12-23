<?php

namespace Venne\OpenAPI\Model;

class RefereeStep
{
    /**
     * `PERSONAL_REFEREE` or `PROFESSIONAL_REFEREE`.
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
     * How a personal referee knows the person. `null` for a professional referee.
     *
     * @var string|null
     */
    public ?string $relationship;
    /**
     * A professional referee's organisation. `null` for a personal referee.
     *
     * @var string|null
     */
    public ?string $organisation;
    /**
     * Checks on a referee.
     *
     * @var RefereeChecks
     */
    public RefereeChecks $checks;
    /**
     * @var RefereeSession|null
     */
    public ?RefereeSession $referee;
}