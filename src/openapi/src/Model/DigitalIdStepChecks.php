<?php

namespace Venne\OpenAPI\Model;

class DigitalIdStepChecks
{
    /**
     * One check's result.
     *
     * @var SessionCheck
     */
    public SessionCheck $fieldsComplete;
    /**
     * A check that an eVisa record was found.
     *
     * @var RecordFoundCheck
     */
    public RecordFoundCheck $recordFound;
    /**
     * A check that an eVisa's permission has started.
     *
     * @var ValidFromCheck
     */
    public ValidFromCheck $validFromReached;
    /**
     * An expiry check.
     *
     * @var NotExpiredCheck
     */
    public NotExpiredCheck $notExpired;
    /**
     * A name check. `reason` is left out when the state says it all.
     *
     * @var NameMatchCheck
     */
    public NameMatchCheck $nameMatch;
    /**
     * One check's result.
     *
     * @var SessionCheck
     */
    public SessionCheck $dateOfBirthMatch;
    /**
     * One check's result.
     *
     * @var SessionCheck
     */
    public SessionCheck $faceMatch;
}