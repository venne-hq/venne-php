<?php

namespace Venne\OpenAPI\Model;

class CheckRiskRequest
{
    /**
     * The ID of the account to check, prefixed with `acc_`. The risk check uses the account's saved details. Send either `account_id` or `first_name`, `last_name` and `date_of_birth`.
     *
     * @var string
     */
    public string $accountId;
    /**
     * Your own reference for this risk check, such as an order ID, to match it with your records. Up to 255 characters.
     *
     * @var string
     */
    public string $referenceId;
    /**
     * The person's first name, or given names. Up to 100 characters. Required unless you send `account_id`.
     *
     * @var string
     */
    public string $firstName;
    /**
     * The person's last name. Up to 100 characters. Required unless you send `account_id`.
     *
     * @var string
     */
    public string $lastName;
    /**
     * The person's date of birth, in `YYYY-MM-DD` format. Can't be in the future. Required unless you send `account_id`.
     *
     * @var string
     */
    public string $dateOfBirth;
    /**
     * The person's email address. Up to 254 characters. Venne checks its history. Can't be sent with `account_id`.
     *
     * @var string
     */
    public string $email;
    /**
     * The person's phone number, in E.164 format. A number without a country code is read as a UK number. Up to 32 characters. Venne checks its history.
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
     * The ID of an artefact [uploaded](/api/v2/upload-artefact) with `purpose` `FACE_SCAN`, prefixed with `art_`. Used to compare the person's face with every face on the Venne network.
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
    /**
     * The enrichments to run. Defaults to none.
     *
     * @var list<string>
     */
    public array $enrichments;
    /**
     * The scores, from 0 to 100, at which enrichments pass or fail. Leave one out to use its default.
     *
     * @var ThresholdParams
     */
    public ThresholdParams $thresholds;
}