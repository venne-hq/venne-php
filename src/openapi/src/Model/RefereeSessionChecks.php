<?php

namespace Venne\OpenAPI\Model;

class RefereeSessionChecks
{
    /**
     * The person's email address and phone number.
     *
     * @var ContactStep
     */
    public ContactStep $contact;
    /**
     * The referee's answer about the person.
     *
     * @var RefereeConfirmationStep
     */
    public RefereeConfirmationStep $confirmation;
    /**
     * @var PhotoIdStep|DigitalIdStep
     */
    public $identity;
    /**
     * The liveness scan.
     *
     * @var LivenessStep
     */
    public LivenessStep $liveness;
}