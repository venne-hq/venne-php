<?php

namespace Venne\OpenAPI\Model;

class CreateAccountRequest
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
     * Your own reference for this account, such as a user ID, to match it with your records. Up to 255 characters.
     *
     * @var string
     */
    protected $referenceId;
    /**
     * The person's first name, or given names. Up to 100 characters. Monitoring needs it.
     *
     * @var string
     */
    protected $firstName;
    /**
     * The person's last name. Up to 100 characters. Monitoring needs it.
     *
     * @var string
     */
    protected $lastName;
    /**
     * The person's date of birth, in `YYYY-MM-DD` format. Can't be in the future. Monitoring needs it.
     *
     * @var string
     */
    protected $dateOfBirth;
    /**
     * The person's email address. Up to 254 characters. Required unless you send `first_name`, `last_name` and `date_of_birth`.
     *
     * @var string
     */
    protected $email;
    /**
     * The person's phone number, in E.164 format. A number without a country code is read as a UK number. Up to 32 characters.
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
     * The ID of an artefact [uploaded](/api/v2/upload-artefact) with `purpose` `FACE_SCAN`, prefixed with `art_`. Saved as the person's face scan.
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
     * Your own reference for this account, such as a user ID, to match it with your records. Up to 255 characters.
     *
     * @return string
     */
    public function getReferenceId(): string
    {
        return $this->referenceId;
    }
    /**
     * Your own reference for this account, such as a user ID, to match it with your records. Up to 255 characters.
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
     * The person's first name, or given names. Up to 100 characters. Monitoring needs it.
     *
     * @return string
     */
    public function getFirstName(): string
    {
        return $this->firstName;
    }
    /**
     * The person's first name, or given names. Up to 100 characters. Monitoring needs it.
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
     * The person's last name. Up to 100 characters. Monitoring needs it.
     *
     * @return string
     */
    public function getLastName(): string
    {
        return $this->lastName;
    }
    /**
     * The person's last name. Up to 100 characters. Monitoring needs it.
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
     * The person's date of birth, in `YYYY-MM-DD` format. Can't be in the future. Monitoring needs it.
     *
     * @return string
     */
    public function getDateOfBirth(): string
    {
        return $this->dateOfBirth;
    }
    /**
     * The person's date of birth, in `YYYY-MM-DD` format. Can't be in the future. Monitoring needs it.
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
     * The person's email address. Up to 254 characters. Required unless you send `first_name`, `last_name` and `date_of_birth`.
     *
     * @return string
     */
    public function getEmail(): string
    {
        return $this->email;
    }
    /**
     * The person's email address. Up to 254 characters. Required unless you send `first_name`, `last_name` and `date_of_birth`.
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
     * The person's phone number, in E.164 format. A number without a country code is read as a UK number. Up to 32 characters.
     *
     * @return string
     */
    public function getPhone(): string
    {
        return $this->phone;
    }
    /**
     * The person's phone number, in E.164 format. A number without a country code is read as a UK number. Up to 32 characters.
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
     * The ID of an artefact [uploaded](/api/v2/upload-artefact) with `purpose` `FACE_SCAN`, prefixed with `art_`. Saved as the person's face scan.
     *
     * @return string
     */
    public function getFaceScanId(): string
    {
        return $this->faceScanId;
    }
    /**
     * The ID of an artefact [uploaded](/api/v2/upload-artefact) with `purpose` `FACE_SCAN`, prefixed with `art_`. Saved as the person's face scan.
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
}