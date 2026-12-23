<?php

namespace Venne\OpenAPI\Model;

class CreateSessionRequest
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
     * The ID of the flow the person will follow.
     *
     * @var string
     */
    protected $flowId;
    /**
     * The ID of the account, prefixed with `acc_`. Send it instead of the person's details. A closed account can't start a session.
     *
     * @var string
     */
    protected $accountId;
    /**
     * Your own reference for this session, such as a user ID, to match it with your records. Up to 255 characters.
     *
     * @var string
     */
    protected $referenceId;
    /**
     * The person's first name, or given names. Up to 100 characters.
     *
     * @var string
     */
    protected $firstName;
    /**
     * The person's last name. Up to 100 characters.
     *
     * @var string
     */
    protected $lastName;
    /**
     * The person's date of birth, in `YYYY-MM-DD` format.
     *
     * @var string
     */
    protected $dateOfBirth;
    /**
     * The person's email address. Required unless you send `account_id`.
     *
     * @var string
     */
    protected $email;
    /**
     * The person's phone number, in E.164 format. Up to 32 characters. Needs `account_id`. It's used for this session only, and the account isn't changed.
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
     * The ID of an artefact [uploaded](/api/v2/upload-artefact) with `purpose` `FACE_SCAN`, prefixed with `art_`. Compared with the photo on the person's document. Needs `account_id`. It's used for this session only, and the account isn't changed.
     *
     * @var string
     */
    protected $faceScanId;
    /**
     * @var SessionRedirectUrls
     */
    protected $redirectUrls;
    /**
     * Your team's display name on the verification. Needs custom branding on your plan. Up to 100 characters.
     *
     * @var string
     */
    protected $teamName;
    /**
     * The ID of an artefact [uploaded](/api/v2/upload-artefact) with `purpose` `LOGO`, prefixed with `art_`. Shown on the verification. Needs custom branding on your plan.
     *
     * @var string
     */
    protected $logoId;
    /**
     * Time at which the session expires, in ISO 8601. Must be in the future. Defaults to the flow's expiry.
     *
     * @var string
     */
    protected $expiresAt;
    /**
     * The ID of the flow the person will follow.
     *
     * @return string
     */
    public function getFlowId(): string
    {
        return $this->flowId;
    }
    /**
     * The ID of the flow the person will follow.
     *
     * @param string $flowId
     *
     * @return self
     */
    public function setFlowId(string $flowId): self
    {
        $this->initialized['flowId'] = true;
        $this->flowId = $flowId;
        return $this;
    }
    /**
     * The ID of the account, prefixed with `acc_`. Send it instead of the person's details. A closed account can't start a session.
     *
     * @return string
     */
    public function getAccountId(): string
    {
        return $this->accountId;
    }
    /**
     * The ID of the account, prefixed with `acc_`. Send it instead of the person's details. A closed account can't start a session.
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
     * Your own reference for this session, such as a user ID, to match it with your records. Up to 255 characters.
     *
     * @return string
     */
    public function getReferenceId(): string
    {
        return $this->referenceId;
    }
    /**
     * Your own reference for this session, such as a user ID, to match it with your records. Up to 255 characters.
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
     * The person's first name, or given names. Up to 100 characters.
     *
     * @return string
     */
    public function getFirstName(): string
    {
        return $this->firstName;
    }
    /**
     * The person's first name, or given names. Up to 100 characters.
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
     * The person's last name. Up to 100 characters.
     *
     * @return string
     */
    public function getLastName(): string
    {
        return $this->lastName;
    }
    /**
     * The person's last name. Up to 100 characters.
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
     * The person's date of birth, in `YYYY-MM-DD` format.
     *
     * @return string
     */
    public function getDateOfBirth(): string
    {
        return $this->dateOfBirth;
    }
    /**
     * The person's date of birth, in `YYYY-MM-DD` format.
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
     * The person's email address. Required unless you send `account_id`.
     *
     * @return string
     */
    public function getEmail(): string
    {
        return $this->email;
    }
    /**
     * The person's email address. Required unless you send `account_id`.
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
     * The person's phone number, in E.164 format. Up to 32 characters. Needs `account_id`. It's used for this session only, and the account isn't changed.
     *
     * @return string
     */
    public function getPhone(): string
    {
        return $this->phone;
    }
    /**
     * The person's phone number, in E.164 format. Up to 32 characters. Needs `account_id`. It's used for this session only, and the account isn't changed.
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
     * The ID of an artefact [uploaded](/api/v2/upload-artefact) with `purpose` `FACE_SCAN`, prefixed with `art_`. Compared with the photo on the person's document. Needs `account_id`. It's used for this session only, and the account isn't changed.
     *
     * @return string
     */
    public function getFaceScanId(): string
    {
        return $this->faceScanId;
    }
    /**
     * The ID of an artefact [uploaded](/api/v2/upload-artefact) with `purpose` `FACE_SCAN`, prefixed with `art_`. Compared with the photo on the person's document. Needs `account_id`. It's used for this session only, and the account isn't changed.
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
     * @return SessionRedirectUrls
     */
    public function getRedirectUrls(): SessionRedirectUrls
    {
        return $this->redirectUrls;
    }
    /**
     * @param SessionRedirectUrls $redirectUrls
     *
     * @return self
     */
    public function setRedirectUrls(SessionRedirectUrls $redirectUrls): self
    {
        $this->initialized['redirectUrls'] = true;
        $this->redirectUrls = $redirectUrls;
        return $this;
    }
    /**
     * Your team's display name on the verification. Needs custom branding on your plan. Up to 100 characters.
     *
     * @return string
     */
    public function getTeamName(): string
    {
        return $this->teamName;
    }
    /**
     * Your team's display name on the verification. Needs custom branding on your plan. Up to 100 characters.
     *
     * @param string $teamName
     *
     * @return self
     */
    public function setTeamName(string $teamName): self
    {
        $this->initialized['teamName'] = true;
        $this->teamName = $teamName;
        return $this;
    }
    /**
     * The ID of an artefact [uploaded](/api/v2/upload-artefact) with `purpose` `LOGO`, prefixed with `art_`. Shown on the verification. Needs custom branding on your plan.
     *
     * @return string
     */
    public function getLogoId(): string
    {
        return $this->logoId;
    }
    /**
     * The ID of an artefact [uploaded](/api/v2/upload-artefact) with `purpose` `LOGO`, prefixed with `art_`. Shown on the verification. Needs custom branding on your plan.
     *
     * @param string $logoId
     *
     * @return self
     */
    public function setLogoId(string $logoId): self
    {
        $this->initialized['logoId'] = true;
        $this->logoId = $logoId;
        return $this;
    }
    /**
     * Time at which the session expires, in ISO 8601. Must be in the future. Defaults to the flow's expiry.
     *
     * @return string
     */
    public function getExpiresAt(): string
    {
        return $this->expiresAt;
    }
    /**
     * Time at which the session expires, in ISO 8601. Must be in the future. Defaults to the flow's expiry.
     *
     * @param string $expiresAt
     *
     * @return self
     */
    public function setExpiresAt(string $expiresAt): self
    {
        $this->initialized['expiresAt'] = true;
        $this->expiresAt = $expiresAt;
        return $this;
    }
}