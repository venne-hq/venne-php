<?php

namespace Venne\OpenAPI\Model;

class RefereeSessionChecks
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
     * The person's email address and phone number.
     *
     * @var ContactStep
     */
    protected $contact;
    /**
     * The referee's answer about the person.
     *
     * @var RefereeConfirmationStep
     */
    protected $confirmation;
    /**
     * @var PhotoIdStep|DigitalIdStep
     */
    protected $identity;
    /**
     * The liveness scan.
     *
     * @var LivenessStep
     */
    protected $liveness;
    /**
     * The person's email address and phone number.
     *
     * @return ContactStep
     */
    public function getContact(): ContactStep
    {
        return $this->contact;
    }
    /**
     * The person's email address and phone number.
     *
     * @param ContactStep $contact
     *
     * @return self
     */
    public function setContact(ContactStep $contact): self
    {
        $this->initialized['contact'] = true;
        $this->contact = $contact;
        return $this;
    }
    /**
     * The referee's answer about the person.
     *
     * @return RefereeConfirmationStep
     */
    public function getConfirmation(): RefereeConfirmationStep
    {
        return $this->confirmation;
    }
    /**
     * The referee's answer about the person.
     *
     * @param RefereeConfirmationStep $confirmation
     *
     * @return self
     */
    public function setConfirmation(RefereeConfirmationStep $confirmation): self
    {
        $this->initialized['confirmation'] = true;
        $this->confirmation = $confirmation;
        return $this;
    }
    /**
     * @return PhotoIdStep|DigitalIdStep
     */
    public function getIdentity()
    {
        return $this->identity;
    }
    /**
     * @param PhotoIdStep|DigitalIdStep $identity
     *
     * @return self
     */
    public function setIdentity($identity): self
    {
        $this->initialized['identity'] = true;
        $this->identity = $identity;
        return $this;
    }
    /**
     * The liveness scan.
     *
     * @return LivenessStep
     */
    public function getLiveness(): LivenessStep
    {
        return $this->liveness;
    }
    /**
     * The liveness scan.
     *
     * @param LivenessStep $liveness
     *
     * @return self
     */
    public function setLiveness(LivenessStep $liveness): self
    {
        $this->initialized['liveness'] = true;
        $this->liveness = $liveness;
        return $this;
    }
}