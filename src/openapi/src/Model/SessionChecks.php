<?php

namespace Venne\OpenAPI\Model;

class SessionChecks
{
    /**
     * The person's email address and phone number.
     *
     * @var ContactStep
     */
    public ContactStep $contact;
    /**
     * @var PhotoIdStep|DigitalIdStep|RefereeStep
     */
    public $identity;
    /**
     * The liveness scan.
     *
     * @var LivenessStep
     */
    public LivenessStep $liveness;
    /**
     * @var OfficialRecordsStep|SupportingDocumentsStep|DigitalIdAddressStep
     */
    public $address;
}