<?php

namespace Venne\OpenAPI\Model;

class UpdateAccountRequest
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
     * Your own reference for this account. Up to 255 characters. `null` removes it.
     *
     * @var string|null
     */
    protected $referenceId;
    /**
     * The person's first name, or given names. Up to 100 characters. Can't be removed.
     *
     * @var string
     */
    protected $firstName;
    /**
     * The person's last name. Up to 100 characters. Can't be removed.
     *
     * @var string
     */
    protected $lastName;
    /**
     * The person's date of birth, in `YYYY-MM-DD` format. Can't be in the future. Can't be removed.
     *
     * @var string
     */
    protected $dateOfBirth;
    /**
     * The person's email address. Up to 254 characters. `null` removes it.
     *
     * @var string|null
     */
    protected $email;
    /**
     * The person's phone number, in E.164 format. A number without a country code is read as a UK number. Up to 32 characters. `null` removes it.
     *
     * @var string|null
     */
    protected $phone;
    /**
     * The person's address. Replaces the whole address. `null` removes it. An address from [Retrieve a postcode](/api/v2/get-postcode) can be sent unchanged. See [Addresses](/addresses).
     *
     * @var UpdateAccountRequestAddress|null
     */
    protected $address;
    /**
     * The ID of an artefact [uploaded](/api/v2/upload-artefact) with `purpose` `FACE_SCAN`, prefixed with `art_`. Replaces the account's face scan. `null` removes it.
     *
     * @var string|null
     */
    protected $faceScanId;
    /**
     * Your own reference for this account. Up to 255 characters. `null` removes it.
     *
     * @return string|null
     */
    public function getReferenceId(): ?string
    {
        return $this->referenceId;
    }
    /**
     * Your own reference for this account. Up to 255 characters. `null` removes it.
     *
     * @param string|null $referenceId
     *
     * @return self
     */
    public function setReferenceId(?string $referenceId): self
    {
        $this->initialized['referenceId'] = true;
        $this->referenceId = $referenceId;
        return $this;
    }
    /**
     * The person's first name, or given names. Up to 100 characters. Can't be removed.
     *
     * @return string
     */
    public function getFirstName(): string
    {
        return $this->firstName;
    }
    /**
     * The person's first name, or given names. Up to 100 characters. Can't be removed.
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
     * The person's last name. Up to 100 characters. Can't be removed.
     *
     * @return string
     */
    public function getLastName(): string
    {
        return $this->lastName;
    }
    /**
     * The person's last name. Up to 100 characters. Can't be removed.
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
     * The person's date of birth, in `YYYY-MM-DD` format. Can't be in the future. Can't be removed.
     *
     * @return string
     */
    public function getDateOfBirth(): string
    {
        return $this->dateOfBirth;
    }
    /**
     * The person's date of birth, in `YYYY-MM-DD` format. Can't be in the future. Can't be removed.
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
     * The person's email address. Up to 254 characters. `null` removes it.
     *
     * @return string|null
     */
    public function getEmail(): ?string
    {
        return $this->email;
    }
    /**
     * The person's email address. Up to 254 characters. `null` removes it.
     *
     * @param string|null $email
     *
     * @return self
     */
    public function setEmail(?string $email): self
    {
        $this->initialized['email'] = true;
        $this->email = $email;
        return $this;
    }
    /**
     * The person's phone number, in E.164 format. A number without a country code is read as a UK number. Up to 32 characters. `null` removes it.
     *
     * @return string|null
     */
    public function getPhone(): ?string
    {
        return $this->phone;
    }
    /**
     * The person's phone number, in E.164 format. A number without a country code is read as a UK number. Up to 32 characters. `null` removes it.
     *
     * @param string|null $phone
     *
     * @return self
     */
    public function setPhone(?string $phone): self
    {
        $this->initialized['phone'] = true;
        $this->phone = $phone;
        return $this;
    }
    /**
     * The person's address. Replaces the whole address. `null` removes it. An address from [Retrieve a postcode](/api/v2/get-postcode) can be sent unchanged. See [Addresses](/addresses).
     *
     * @return UpdateAccountRequestAddress|null
     */
    public function getAddress(): ?UpdateAccountRequestAddress
    {
        return $this->address;
    }
    /**
     * The person's address. Replaces the whole address. `null` removes it. An address from [Retrieve a postcode](/api/v2/get-postcode) can be sent unchanged. See [Addresses](/addresses).
     *
     * @param UpdateAccountRequestAddress|null $address
     *
     * @return self
     */
    public function setAddress(?UpdateAccountRequestAddress $address): self
    {
        $this->initialized['address'] = true;
        $this->address = $address;
        return $this;
    }
    /**
     * The ID of an artefact [uploaded](/api/v2/upload-artefact) with `purpose` `FACE_SCAN`, prefixed with `art_`. Replaces the account's face scan. `null` removes it.
     *
     * @return string|null
     */
    public function getFaceScanId(): ?string
    {
        return $this->faceScanId;
    }
    /**
     * The ID of an artefact [uploaded](/api/v2/upload-artefact) with `purpose` `FACE_SCAN`, prefixed with `art_`. Replaces the account's face scan. `null` removes it.
     *
     * @param string|null $faceScanId
     *
     * @return self
     */
    public function setFaceScanId(?string $faceScanId): self
    {
        $this->initialized['faceScanId'] = true;
        $this->faceScanId = $faceScanId;
        return $this;
    }
}