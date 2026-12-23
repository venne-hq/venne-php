<?php

namespace Venne\OpenAPI\Model;

class CreateAccountRequest
{
    /**
     * Your own reference for this account, such as a user ID, to match it with your records. Up to 255 characters.
     *
     * @var string
     */
    public string $referenceId;
    /**
     * The person's first name, or given names. Up to 100 characters. Monitoring needs it.
     *
     * @var string
     */
    public string $firstName;
    /**
     * The person's last name. Up to 100 characters. Monitoring needs it.
     *
     * @var string
     */
    public string $lastName;
    /**
     * The person's date of birth, in `YYYY-MM-DD` format. Can't be in the future. Monitoring needs it.
     *
     * @var string
     */
    public string $dateOfBirth;
    /**
     * The person's email address. Up to 254 characters. Required unless you send `first_name`, `last_name` and `date_of_birth`.
     *
     * @var string
     */
    public string $email;
    /**
     * The person's phone number, in E.164 format. A number without a country code is read as a UK number. Up to 32 characters.
     *
     * @var string
     */
    public string $phone;
    /**
     * An address, as separate fields. Each is up to 200 characters. See [Addresses](/addresses).
     *
     * @var AddressParams
     */
    public AddressParams $address;
    /**
     * The ID of an artefact [uploaded](/api/v2/upload-artefact) with `purpose` `FACE_SCAN`, prefixed with `art_`. Saved as the person's face scan.
     *
     * @var string
     */
    public string $faceScanId;
    /**
     * Whether to monitor an account.
     *
     * @var MonitoringParams
     */
    public MonitoringParams $monitoring;
}