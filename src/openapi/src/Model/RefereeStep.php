<?php

namespace Venne\OpenAPI\Model;

class RefereeStep
{
    /**
     * @var array
     */
    protected $initialized = [];
    public function isInitialized($property): bool
    {
        return array_key_exists($property, $this->initialized);
    }
    /**
     * `PERSONAL_REFEREE` or `PROFESSIONAL_REFEREE`.
     *
     * @var string
     */
    protected $type;
    /**
     * | Value | Meaning |
     * |---|---|
     * | `PASS` | The step passed. |
     * | `FAIL` | The step failed. |
     * | `IN_PROGRESS` | The person hasn't finished the step. |
     *
     * @var string
     */
    protected $state;
    /**
     * Time at which the person submitted the step, in ISO 8601.
     *
     * @var string
     */
    protected $submittedAt;
    /**
     * How a personal referee knows the person. `null` for a professional referee.
     *
     * @var string|null
     */
    protected $relationship;
    /**
     * A professional referee's organisation. `null` for a personal referee.
     *
     * @var string|null
     */
    protected $organisation;
    /**
     * Checks on a referee.
     *
     * @var RefereeChecks
     */
    protected $checks;
    /**
     * @var RefereeStepReferee|null
     */
    protected $referee;
    /**
     * `PERSONAL_REFEREE` or `PROFESSIONAL_REFEREE`.
     *
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }
    /**
     * `PERSONAL_REFEREE` or `PROFESSIONAL_REFEREE`.
     *
     * @param string $type
     *
     * @return self
     */
    public function setType(string $type): self
    {
        $this->initialized['type'] = true;
        $this->type = $type;
        return $this;
    }
    /**
     * | Value | Meaning |
     * |---|---|
     * | `PASS` | The step passed. |
     * | `FAIL` | The step failed. |
     * | `IN_PROGRESS` | The person hasn't finished the step. |
     *
     * @return string
     */
    public function getState(): string
    {
        return $this->state;
    }
    /**
    * | Value | Meaning |
    |---|---|
    | `PASS` | The step passed. |
    | `FAIL` | The step failed. |
    | `IN_PROGRESS` | The person hasn't finished the step. |
    *
    * @param string $state
    *
    * @return self
    */
    public function setState(string $state): self
    {
        $this->initialized['state'] = true;
        $this->state = $state;
        return $this;
    }
    /**
     * Time at which the person submitted the step, in ISO 8601.
     *
     * @return string
     */
    public function getSubmittedAt(): string
    {
        return $this->submittedAt;
    }
    /**
     * Time at which the person submitted the step, in ISO 8601.
     *
     * @param string $submittedAt
     *
     * @return self
     */
    public function setSubmittedAt(string $submittedAt): self
    {
        $this->initialized['submittedAt'] = true;
        $this->submittedAt = $submittedAt;
        return $this;
    }
    /**
     * How a personal referee knows the person. `null` for a professional referee.
     *
     * @return string|null
     */
    public function getRelationship(): ?string
    {
        return $this->relationship;
    }
    /**
     * How a personal referee knows the person. `null` for a professional referee.
     *
     * @param string|null $relationship
     *
     * @return self
     */
    public function setRelationship(?string $relationship): self
    {
        $this->initialized['relationship'] = true;
        $this->relationship = $relationship;
        return $this;
    }
    /**
     * A professional referee's organisation. `null` for a personal referee.
     *
     * @return string|null
     */
    public function getOrganisation(): ?string
    {
        return $this->organisation;
    }
    /**
     * A professional referee's organisation. `null` for a personal referee.
     *
     * @param string|null $organisation
     *
     * @return self
     */
    public function setOrganisation(?string $organisation): self
    {
        $this->initialized['organisation'] = true;
        $this->organisation = $organisation;
        return $this;
    }
    /**
     * Checks on a referee.
     *
     * @return RefereeChecks
     */
    public function getChecks(): RefereeChecks
    {
        return $this->checks;
    }
    /**
     * Checks on a referee.
     *
     * @param RefereeChecks $checks
     *
     * @return self
     */
    public function setChecks(RefereeChecks $checks): self
    {
        $this->initialized['checks'] = true;
        $this->checks = $checks;
        return $this;
    }
    /**
     * @return RefereeStepReferee|null
     */
    public function getReferee(): ?RefereeStepReferee
    {
        return $this->referee;
    }
    /**
     * @param RefereeStepReferee|null $referee
     *
     * @return self
     */
    public function setReferee(?RefereeStepReferee $referee): self
    {
        $this->initialized['referee'] = true;
        $this->referee = $referee;
        return $this;
    }
}