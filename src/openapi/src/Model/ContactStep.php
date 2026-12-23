<?php

namespace Venne\OpenAPI\Model;

class ContactStep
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
     * @var ContactStepEmail|null
     */
    protected $email;
    /**
     * @var ContactStepPhone|null
     */
    protected $phone;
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
     * @return ContactStepEmail|null
     */
    public function getEmail(): ?ContactStepEmail
    {
        return $this->email;
    }
    /**
     * @param ContactStepEmail|null $email
     *
     * @return self
     */
    public function setEmail(?ContactStepEmail $email): self
    {
        $this->initialized['email'] = true;
        $this->email = $email;
        return $this;
    }
    /**
     * @return ContactStepPhone|null
     */
    public function getPhone(): ?ContactStepPhone
    {
        return $this->phone;
    }
    /**
     * @param ContactStepPhone|null $phone
     *
     * @return self
     */
    public function setPhone(?ContactStepPhone $phone): self
    {
        $this->initialized['phone'] = true;
        $this->phone = $phone;
        return $this;
    }
}