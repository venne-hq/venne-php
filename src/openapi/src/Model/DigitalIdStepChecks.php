<?php

namespace Venne\OpenAPI\Model;

class DigitalIdStepChecks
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
     * One check's result.
     *
     * @var SessionCheck
     */
    protected $fieldsComplete;
    /**
     * A check that an eVisa record was found.
     *
     * @var RecordFoundCheck
     */
    protected $recordFound;
    /**
     * A check that an eVisa's permission has started.
     *
     * @var ValidFromCheck
     */
    protected $validFromReached;
    /**
     * An expiry check.
     *
     * @var NotExpiredCheck
     */
    protected $notExpired;
    /**
     * A name check. `reason` is left out when the state says it all.
     *
     * @var NameMatchCheck
     */
    protected $nameMatch;
    /**
     * One check's result.
     *
     * @var SessionCheck
     */
    protected $dateOfBirthMatch;
    /**
     * One check's result.
     *
     * @var SessionCheck
     */
    protected $faceMatch;
    /**
     * One check's result.
     *
     * @return SessionCheck
     */
    public function getFieldsComplete(): SessionCheck
    {
        return $this->fieldsComplete;
    }
    /**
     * One check's result.
     *
     * @param SessionCheck $fieldsComplete
     *
     * @return self
     */
    public function setFieldsComplete(SessionCheck $fieldsComplete): self
    {
        $this->initialized['fieldsComplete'] = true;
        $this->fieldsComplete = $fieldsComplete;
        return $this;
    }
    /**
     * A check that an eVisa record was found.
     *
     * @return RecordFoundCheck
     */
    public function getRecordFound(): RecordFoundCheck
    {
        return $this->recordFound;
    }
    /**
     * A check that an eVisa record was found.
     *
     * @param RecordFoundCheck $recordFound
     *
     * @return self
     */
    public function setRecordFound(RecordFoundCheck $recordFound): self
    {
        $this->initialized['recordFound'] = true;
        $this->recordFound = $recordFound;
        return $this;
    }
    /**
     * A check that an eVisa's permission has started.
     *
     * @return ValidFromCheck
     */
    public function getValidFromReached(): ValidFromCheck
    {
        return $this->validFromReached;
    }
    /**
     * A check that an eVisa's permission has started.
     *
     * @param ValidFromCheck $validFromReached
     *
     * @return self
     */
    public function setValidFromReached(ValidFromCheck $validFromReached): self
    {
        $this->initialized['validFromReached'] = true;
        $this->validFromReached = $validFromReached;
        return $this;
    }
    /**
     * An expiry check.
     *
     * @return NotExpiredCheck
     */
    public function getNotExpired(): NotExpiredCheck
    {
        return $this->notExpired;
    }
    /**
     * An expiry check.
     *
     * @param NotExpiredCheck $notExpired
     *
     * @return self
     */
    public function setNotExpired(NotExpiredCheck $notExpired): self
    {
        $this->initialized['notExpired'] = true;
        $this->notExpired = $notExpired;
        return $this;
    }
    /**
     * A name check. `reason` is left out when the state says it all.
     *
     * @return NameMatchCheck
     */
    public function getNameMatch(): NameMatchCheck
    {
        return $this->nameMatch;
    }
    /**
     * A name check. `reason` is left out when the state says it all.
     *
     * @param NameMatchCheck $nameMatch
     *
     * @return self
     */
    public function setNameMatch(NameMatchCheck $nameMatch): self
    {
        $this->initialized['nameMatch'] = true;
        $this->nameMatch = $nameMatch;
        return $this;
    }
    /**
     * One check's result.
     *
     * @return SessionCheck
     */
    public function getDateOfBirthMatch(): SessionCheck
    {
        return $this->dateOfBirthMatch;
    }
    /**
     * One check's result.
     *
     * @param SessionCheck $dateOfBirthMatch
     *
     * @return self
     */
    public function setDateOfBirthMatch(SessionCheck $dateOfBirthMatch): self
    {
        $this->initialized['dateOfBirthMatch'] = true;
        $this->dateOfBirthMatch = $dateOfBirthMatch;
        return $this;
    }
    /**
     * One check's result.
     *
     * @return SessionCheck
     */
    public function getFaceMatch(): SessionCheck
    {
        return $this->faceMatch;
    }
    /**
     * One check's result.
     *
     * @param SessionCheck $faceMatch
     *
     * @return self
     */
    public function setFaceMatch(SessionCheck $faceMatch): self
    {
        $this->initialized['faceMatch'] = true;
        $this->faceMatch = $faceMatch;
        return $this;
    }
}