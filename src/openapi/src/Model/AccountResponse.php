<?php

namespace Venne\OpenAPI\Model;

class AccountResponse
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
     * The ID of the account, prefixed with `acc_`.
     *
     * @var string
     */
    protected $id;
    /**
     * Your own reference for this account. `null` when it has none.
     *
     * @var string|null
     */
    protected $referenceId;
    /**
     * The person's first name, or given names. `null` when the account has none.
     *
     * @var string|null
     */
    protected $firstName;
    /**
     * The person's last name. `null` when the account has none.
     *
     * @var string|null
     */
    protected $lastName;
    /**
     * The person's date of birth, in `YYYY-MM-DD` format. `null` when the account has none.
     *
     * @var string|null
     */
    protected $dateOfBirth;
    /**
     * The person's email address, in lower case. `null` when the account has none.
     *
     * @var string|null
     */
    protected $email;
    /**
     * The person's phone number, in E.164 format. `null` when the account has none.
     *
     * @var string|null
     */
    protected $phone;
    /**
     * The person's address. `null` when the account has none.
     *
     * @var AccountResponseAddress|null
     */
    protected $address;
    /**
     * The ID of the artefact holding the person's face scan, prefixed with `art_`. The image is never returned. `null` when the account has none.
     *
     * @var string|null
     */
    protected $faceScanId;
    /**
     * Whether an account is monitored, and since when.
     *
     * @var AccountMonitoring
     */
    protected $monitoring;
    /**
     * Time at which the account was created, in ISO 8601.
     *
     * @var string
     */
    protected $createdAt;
    /**
     * Time at which the account was last updated, in ISO 8601.
     *
     * @var string
     */
    protected $updatedAt;
    /**
     * Time at which the account was blocked, in ISO 8601. `null` when it isn't blocked.
     *
     * @var string|null
     */
    protected $blockedAt;
    /**
     * Why the account is blocked. `null` when it isn't blocked.
     *
     * @var AccountResponseBlockDetails|null
     */
    protected $blockDetails;
    /**
     * Time at which the account was closed, in ISO 8601. `null` when the account isn't closed.
     *
     * @var string|null
     */
    protected $closedAt;
    /**
     * Only on an erased object, always `true`.
     *
     * @var bool
     */
    protected $deleted;
    /**
     * The ID of the account, prefixed with `acc_`.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * The ID of the account, prefixed with `acc_`.
     *
     * @param string $id
     *
     * @return self
     */
    public function setId(string $id): self
    {
        $this->initialized['id'] = true;
        $this->id = $id;
        return $this;
    }
    /**
     * Your own reference for this account. `null` when it has none.
     *
     * @return string|null
     */
    public function getReferenceId(): ?string
    {
        return $this->referenceId;
    }
    /**
     * Your own reference for this account. `null` when it has none.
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
     * The person's first name, or given names. `null` when the account has none.
     *
     * @return string|null
     */
    public function getFirstName(): ?string
    {
        return $this->firstName;
    }
    /**
     * The person's first name, or given names. `null` when the account has none.
     *
     * @param string|null $firstName
     *
     * @return self
     */
    public function setFirstName(?string $firstName): self
    {
        $this->initialized['firstName'] = true;
        $this->firstName = $firstName;
        return $this;
    }
    /**
     * The person's last name. `null` when the account has none.
     *
     * @return string|null
     */
    public function getLastName(): ?string
    {
        return $this->lastName;
    }
    /**
     * The person's last name. `null` when the account has none.
     *
     * @param string|null $lastName
     *
     * @return self
     */
    public function setLastName(?string $lastName): self
    {
        $this->initialized['lastName'] = true;
        $this->lastName = $lastName;
        return $this;
    }
    /**
     * The person's date of birth, in `YYYY-MM-DD` format. `null` when the account has none.
     *
     * @return string|null
     */
    public function getDateOfBirth(): ?string
    {
        return $this->dateOfBirth;
    }
    /**
     * The person's date of birth, in `YYYY-MM-DD` format. `null` when the account has none.
     *
     * @param string|null $dateOfBirth
     *
     * @return self
     */
    public function setDateOfBirth(?string $dateOfBirth): self
    {
        $this->initialized['dateOfBirth'] = true;
        $this->dateOfBirth = $dateOfBirth;
        return $this;
    }
    /**
     * The person's email address, in lower case. `null` when the account has none.
     *
     * @return string|null
     */
    public function getEmail(): ?string
    {
        return $this->email;
    }
    /**
     * The person's email address, in lower case. `null` when the account has none.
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
     * The person's phone number, in E.164 format. `null` when the account has none.
     *
     * @return string|null
     */
    public function getPhone(): ?string
    {
        return $this->phone;
    }
    /**
     * The person's phone number, in E.164 format. `null` when the account has none.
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
     * The person's address. `null` when the account has none.
     *
     * @return AccountResponseAddress|null
     */
    public function getAddress(): ?AccountResponseAddress
    {
        return $this->address;
    }
    /**
     * The person's address. `null` when the account has none.
     *
     * @param AccountResponseAddress|null $address
     *
     * @return self
     */
    public function setAddress(?AccountResponseAddress $address): self
    {
        $this->initialized['address'] = true;
        $this->address = $address;
        return $this;
    }
    /**
     * The ID of the artefact holding the person's face scan, prefixed with `art_`. The image is never returned. `null` when the account has none.
     *
     * @return string|null
     */
    public function getFaceScanId(): ?string
    {
        return $this->faceScanId;
    }
    /**
     * The ID of the artefact holding the person's face scan, prefixed with `art_`. The image is never returned. `null` when the account has none.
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
    /**
     * Whether an account is monitored, and since when.
     *
     * @return AccountMonitoring
     */
    public function getMonitoring(): AccountMonitoring
    {
        return $this->monitoring;
    }
    /**
     * Whether an account is monitored, and since when.
     *
     * @param AccountMonitoring $monitoring
     *
     * @return self
     */
    public function setMonitoring(AccountMonitoring $monitoring): self
    {
        $this->initialized['monitoring'] = true;
        $this->monitoring = $monitoring;
        return $this;
    }
    /**
     * Time at which the account was created, in ISO 8601.
     *
     * @return string
     */
    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }
    /**
     * Time at which the account was created, in ISO 8601.
     *
     * @param string $createdAt
     *
     * @return self
     */
    public function setCreatedAt(string $createdAt): self
    {
        $this->initialized['createdAt'] = true;
        $this->createdAt = $createdAt;
        return $this;
    }
    /**
     * Time at which the account was last updated, in ISO 8601.
     *
     * @return string
     */
    public function getUpdatedAt(): string
    {
        return $this->updatedAt;
    }
    /**
     * Time at which the account was last updated, in ISO 8601.
     *
     * @param string $updatedAt
     *
     * @return self
     */
    public function setUpdatedAt(string $updatedAt): self
    {
        $this->initialized['updatedAt'] = true;
        $this->updatedAt = $updatedAt;
        return $this;
    }
    /**
     * Time at which the account was blocked, in ISO 8601. `null` when it isn't blocked.
     *
     * @return string|null
     */
    public function getBlockedAt(): ?string
    {
        return $this->blockedAt;
    }
    /**
     * Time at which the account was blocked, in ISO 8601. `null` when it isn't blocked.
     *
     * @param string|null $blockedAt
     *
     * @return self
     */
    public function setBlockedAt(?string $blockedAt): self
    {
        $this->initialized['blockedAt'] = true;
        $this->blockedAt = $blockedAt;
        return $this;
    }
    /**
     * Why the account is blocked. `null` when it isn't blocked.
     *
     * @return AccountResponseBlockDetails|null
     */
    public function getBlockDetails(): ?AccountResponseBlockDetails
    {
        return $this->blockDetails;
    }
    /**
     * Why the account is blocked. `null` when it isn't blocked.
     *
     * @param AccountResponseBlockDetails|null $blockDetails
     *
     * @return self
     */
    public function setBlockDetails(?AccountResponseBlockDetails $blockDetails): self
    {
        $this->initialized['blockDetails'] = true;
        $this->blockDetails = $blockDetails;
        return $this;
    }
    /**
     * Time at which the account was closed, in ISO 8601. `null` when the account isn't closed.
     *
     * @return string|null
     */
    public function getClosedAt(): ?string
    {
        return $this->closedAt;
    }
    /**
     * Time at which the account was closed, in ISO 8601. `null` when the account isn't closed.
     *
     * @param string|null $closedAt
     *
     * @return self
     */
    public function setClosedAt(?string $closedAt): self
    {
        $this->initialized['closedAt'] = true;
        $this->closedAt = $closedAt;
        return $this;
    }
    /**
     * Only on an erased object, always `true`.
     *
     * @return bool
     */
    public function getDeleted(): bool
    {
        return $this->deleted;
    }
    /**
     * Only on an erased object, always `true`.
     *
     * @param bool $deleted
     *
     * @return self
     */
    public function setDeleted(bool $deleted): self
    {
        $this->initialized['deleted'] = true;
        $this->deleted = $deleted;
        return $this;
    }
}