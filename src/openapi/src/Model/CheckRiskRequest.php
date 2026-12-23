<?php

namespace Venne\OpenAPI\Model;

class CheckRiskRequest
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
     * The ID of the account to check, prefixed with `acc_`. The risk check uses the account's saved details. Send either `account_id` or `first_name`, `last_name` and `date_of_birth`.
     *
     * @var string
     */
    protected $accountId;
    /**
     * Your own reference for this risk check, such as an order ID, to match it with your records. Up to 255 characters.
     *
     * @var string
     */
    protected $referenceId;
    /**
     * The person's first name, or given names. Up to 100 characters. Required unless you send `account_id`.
     *
     * @var string
     */
    protected $firstName;
    /**
     * The person's last name. Up to 100 characters. Required unless you send `account_id`.
     *
     * @var string
     */
    protected $lastName;
    /**
     * The person's date of birth, in `YYYY-MM-DD` format. Can't be in the future. Required unless you send `account_id`.
     *
     * @var string
     */
    protected $dateOfBirth;
    /**
     * The person's email address. Up to 254 characters. Venne checks its history. Can't be sent with `account_id`.
     *
     * @var string
     */
    protected $email;
    /**
     * The person's phone number, in E.164 format. A number without a country code is read as a UK number. Up to 32 characters. Venne checks its history.
     *
     * @var string
     */
    protected $phone;
    /**
     * An address, as separate fields. Each is up to 200 characters. See [Addresses](/addresses).
     *
     * @var AddressParams
     */
    protected $address;
    /**
     * The ID of an artefact [uploaded](/api/v2/upload-artefact) with `purpose` `FACE_SCAN`, prefixed with `art_`. Used to compare the person's face with every face on the Venne network.
     *
     * @var string
     */
    protected $faceScanId;
    /**
     * Whether to monitor an account.
     *
     * @var MonitoringParams
     */
    protected $monitoring;
    /**
     * The enrichments to run. Defaults to none.
     *
     * @var list<string>
     */
    protected $enrichments;
    /**
     * The scores, from 0 to 100, at which enrichments pass or fail. Leave one out to use its default.
     *
     * @var ThresholdParams
     */
    protected $thresholds;
    /**
     * The ID of the account to check, prefixed with `acc_`. The risk check uses the account's saved details. Send either `account_id` or `first_name`, `last_name` and `date_of_birth`.
     *
     * @return string
     */
    public function getAccountId(): string
    {
        return $this->accountId;
    }
    /**
     * The ID of the account to check, prefixed with `acc_`. The risk check uses the account's saved details. Send either `account_id` or `first_name`, `last_name` and `date_of_birth`.
     *
     * @param string $accountId
     *
     * @return self
     */
    public function setAccountId(string $accountId): self
    {
        $this->initialized['accountId'] = true;
        $this->accountId = $accountId;
        return $this;
    }
    /**
     * Your own reference for this risk check, such as an order ID, to match it with your records. Up to 255 characters.
     *
     * @return string
     */
    public function getReferenceId(): string
    {
        return $this->referenceId;
    }
    /**
     * Your own reference for this risk check, such as an order ID, to match it with your records. Up to 255 characters.
     *
     * @param string $referenceId
     *
     * @return self
     */
    public function setReferenceId(string $referenceId): self
    {
        $this->initialized['referenceId'] = true;
        $this->referenceId = $referenceId;
        return $this;
    }
    /**
     * The person's first name, or given names. Up to 100 characters. Required unless you send `account_id`.
     *
     * @return string
     */
    public function getFirstName(): string
    {
        return $this->firstName;
    }
    /**
     * The person's first name, or given names. Up to 100 characters. Required unless you send `account_id`.
     *
     * @param string $firstName
     *
     * @return self
     */
    public function setFirstName(string $firstName): self
    {
        $this->initialized['firstName'] = true;
        $this->firstName = $firstName;
        return $this;
    }
    /**
     * The person's last name. Up to 100 characters. Required unless you send `account_id`.
     *
     * @return string
     */
    public function getLastName(): string
    {
        return $this->lastName;
    }
    /**
     * The person's last name. Up to 100 characters. Required unless you send `account_id`.
     *
     * @param string $lastName
     *
     * @return self
     */
    public function setLastName(string $lastName): self
    {
        $this->initialized['lastName'] = true;
        $this->lastName = $lastName;
        return $this;
    }
    /**
     * The person's date of birth, in `YYYY-MM-DD` format. Can't be in the future. Required unless you send `account_id`.
     *
     * @return string
     */
    public function getDateOfBirth(): string
    {
        return $this->dateOfBirth;
    }
    /**
     * The person's date of birth, in `YYYY-MM-DD` format. Can't be in the future. Required unless you send `account_id`.
     *
     * @param string $dateOfBirth
     *
     * @return self
     */
    public function setDateOfBirth(string $dateOfBirth): self
    {
        $this->initialized['dateOfBirth'] = true;
        $this->dateOfBirth = $dateOfBirth;
        return $this;
    }
    /**
     * The person's email address. Up to 254 characters. Venne checks its history. Can't be sent with `account_id`.
     *
     * @return string
     */
    public function getEmail(): string
    {
        return $this->email;
    }
    /**
     * The person's email address. Up to 254 characters. Venne checks its history. Can't be sent with `account_id`.
     *
     * @param string $email
     *
     * @return self
     */
    public function setEmail(string $email): self
    {
        $this->initialized['email'] = true;
        $this->email = $email;
        return $this;
    }
    /**
     * The person's phone number, in E.164 format. A number without a country code is read as a UK number. Up to 32 characters. Venne checks its history.
     *
     * @return string
     */
    public function getPhone(): string
    {
        return $this->phone;
    }
    /**
     * The person's phone number, in E.164 format. A number without a country code is read as a UK number. Up to 32 characters. Venne checks its history.
     *
     * @param string $phone
     *
     * @return self
     */
    public function setPhone(string $phone): self
    {
        $this->initialized['phone'] = true;
        $this->phone = $phone;
        return $this;
    }
    /**
     * An address, as separate fields. Each is up to 200 characters. See [Addresses](/addresses).
     *
     * @return AddressParams
     */
    public function getAddress(): AddressParams
    {
        return $this->address;
    }
    /**
     * An address, as separate fields. Each is up to 200 characters. See [Addresses](/addresses).
     *
     * @param AddressParams $address
     *
     * @return self
     */
    public function setAddress(AddressParams $address): self
    {
        $this->initialized['address'] = true;
        $this->address = $address;
        return $this;
    }
    /**
     * The ID of an artefact [uploaded](/api/v2/upload-artefact) with `purpose` `FACE_SCAN`, prefixed with `art_`. Used to compare the person's face with every face on the Venne network.
     *
     * @return string
     */
    public function getFaceScanId(): string
    {
        return $this->faceScanId;
    }
    /**
     * The ID of an artefact [uploaded](/api/v2/upload-artefact) with `purpose` `FACE_SCAN`, prefixed with `art_`. Used to compare the person's face with every face on the Venne network.
     *
     * @param string $faceScanId
     *
     * @return self
     */
    public function setFaceScanId(string $faceScanId): self
    {
        $this->initialized['faceScanId'] = true;
        $this->faceScanId = $faceScanId;
        return $this;
    }
    /**
     * Whether to monitor an account.
     *
     * @return MonitoringParams
     */
    public function getMonitoring(): MonitoringParams
    {
        return $this->monitoring;
    }
    /**
     * Whether to monitor an account.
     *
     * @param MonitoringParams $monitoring
     *
     * @return self
     */
    public function setMonitoring(MonitoringParams $monitoring): self
    {
        $this->initialized['monitoring'] = true;
        $this->monitoring = $monitoring;
        return $this;
    }
    /**
     * The enrichments to run. Defaults to none.
     *
     * @return list<string>
     */
    public function getEnrichments(): array
    {
        return $this->enrichments;
    }
    /**
     * The enrichments to run. Defaults to none.
     *
     * @param list<string> $enrichments
     *
     * @return self
     */
    public function setEnrichments(array $enrichments): self
    {
        $this->initialized['enrichments'] = true;
        $this->enrichments = $enrichments;
        return $this;
    }
    /**
     * The scores, from 0 to 100, at which enrichments pass or fail. Leave one out to use its default.
     *
     * @return ThresholdParams
     */
    public function getThresholds(): ThresholdParams
    {
        return $this->thresholds;
    }
    /**
     * The scores, from 0 to 100, at which enrichments pass or fail. Leave one out to use its default.
     *
     * @param ThresholdParams $thresholds
     *
     * @return self
     */
    public function setThresholds(ThresholdParams $thresholds): self
    {
        $this->initialized['thresholds'] = true;
        $this->thresholds = $thresholds;
        return $this;
    }
}