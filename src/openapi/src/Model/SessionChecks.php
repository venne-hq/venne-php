<?php

namespace Venne\OpenAPI\Model;

class SessionChecks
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
     * @var PhotoIdStep|DigitalIdStep|RefereeStep
     */
    protected $identity;
    /**
     * The liveness scan.
     *
     * @var LivenessStep
     */
    protected $liveness;
    /**
     * @var OfficialRecordsStep|SupportingDocumentsStep|DigitalIdAddressStep
     */
    protected $address;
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
     * @return PhotoIdStep|DigitalIdStep|RefereeStep
     */
    public function getIdentity()
    {
        return $this->identity;
    }
    /**
     * @param PhotoIdStep|DigitalIdStep|RefereeStep $identity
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
    /**
     * @return OfficialRecordsStep|SupportingDocumentsStep|DigitalIdAddressStep
     */
    public function getAddress()
    {
        return $this->address;
    }
    /**
     * @param OfficialRecordsStep|SupportingDocumentsStep|DigitalIdAddressStep $address
     *
     * @return self
     */
    public function setAddress($address): self
    {
        $this->initialized['address'] = true;
        $this->address = $address;
        return $this;
    }
}