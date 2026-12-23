<?php

namespace Venne\OpenAPI\Model;

class DigitalIdAddressStep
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
     * Always `"DIGITAL_ID"`.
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
     * @var DigitalIdAddressStepAddress|null
     */
    protected $address;
    /**
     * Always `"DIGITAL_ID"`.
     *
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }
    /**
     * Always `"DIGITAL_ID"`.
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
     * @return DigitalIdAddressStepAddress|null
     */
    public function getAddress(): ?DigitalIdAddressStepAddress
    {
        return $this->address;
    }
    /**
     * @param DigitalIdAddressStepAddress|null $address
     *
     * @return self
     */
    public function setAddress(?DigitalIdAddressStepAddress $address): self
    {
        $this->initialized['address'] = true;
        $this->address = $address;
        return $this;
    }
}