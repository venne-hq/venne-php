<?php

namespace Venne\OpenAPI\Model;

use Venne\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Venne\OpenAPI\Runtime\AdditionalPropertiesInterface;
class RetrieveSessionResponseCertifiedDetails implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var array
     */
    protected $initialized = [];
    public function isInitialized($property): bool
    {
        return array_key_exists($property, $this->initialized);
    }
    /**
     * The scheme, such as `"RIGHT_TO_WORK"`.
     *
     * @var string
     */
    protected $checkType;
    /**
     * @var bool
     */
    protected $identityVerified;
    /**
     * In `YYYY-MM-DD` format. `null` unless `identity_verified` is `true`.
     *
     * @var string|null
     */
    protected $dateOfIdentityCheck;
    /**
     * `null` except on DBS flows.
     *
     * @var bool|null
     */
    protected $addressVerified;
    /**
     * In `YYYY-MM-DD` format. `null` unless `address_verified` is `true`.
     *
     * @var string|null
     */
    protected $dateOfAddressCheck;
    /**
     * @var string
     */
    protected $evidenceCheckedBy;
    /**
     * @var string
     */
    protected $trustFrameworkVersion;
    /**
     * @var bool
     */
    protected $supplementaryCodeCompliant;
    /**
     * @var string
     */
    protected $registrationEntry;
    /**
     * The scheme, such as `"RIGHT_TO_WORK"`.
     *
     * @return string
     */
    public function getCheckType(): string
    {
        return $this->checkType;
    }
    /**
     * The scheme, such as `"RIGHT_TO_WORK"`.
     *
     * @param string $checkType
     *
     * @return self
     */
    public function setCheckType(string $checkType): self
    {
        $this->initialized['checkType'] = true;
        $this->checkType = $checkType;
        return $this;
    }
    /**
     * @return bool
     */
    public function getIdentityVerified(): bool
    {
        return $this->identityVerified;
    }
    /**
     * @param bool $identityVerified
     *
     * @return self
     */
    public function setIdentityVerified(bool $identityVerified): self
    {
        $this->initialized['identityVerified'] = true;
        $this->identityVerified = $identityVerified;
        return $this;
    }
    /**
     * In `YYYY-MM-DD` format. `null` unless `identity_verified` is `true`.
     *
     * @return string|null
     */
    public function getDateOfIdentityCheck(): ?string
    {
        return $this->dateOfIdentityCheck;
    }
    /**
     * In `YYYY-MM-DD` format. `null` unless `identity_verified` is `true`.
     *
     * @param string|null $dateOfIdentityCheck
     *
     * @return self
     */
    public function setDateOfIdentityCheck(?string $dateOfIdentityCheck): self
    {
        $this->initialized['dateOfIdentityCheck'] = true;
        $this->dateOfIdentityCheck = $dateOfIdentityCheck;
        return $this;
    }
    /**
     * `null` except on DBS flows.
     *
     * @return bool|null
     */
    public function getAddressVerified(): ?bool
    {
        return $this->addressVerified;
    }
    /**
     * `null` except on DBS flows.
     *
     * @param bool|null $addressVerified
     *
     * @return self
     */
    public function setAddressVerified(?bool $addressVerified): self
    {
        $this->initialized['addressVerified'] = true;
        $this->addressVerified = $addressVerified;
        return $this;
    }
    /**
     * In `YYYY-MM-DD` format. `null` unless `address_verified` is `true`.
     *
     * @return string|null
     */
    public function getDateOfAddressCheck(): ?string
    {
        return $this->dateOfAddressCheck;
    }
    /**
     * In `YYYY-MM-DD` format. `null` unless `address_verified` is `true`.
     *
     * @param string|null $dateOfAddressCheck
     *
     * @return self
     */
    public function setDateOfAddressCheck(?string $dateOfAddressCheck): self
    {
        $this->initialized['dateOfAddressCheck'] = true;
        $this->dateOfAddressCheck = $dateOfAddressCheck;
        return $this;
    }
    /**
     * @return string
     */
    public function getEvidenceCheckedBy(): string
    {
        return $this->evidenceCheckedBy;
    }
    /**
     * @param string $evidenceCheckedBy
     *
     * @return self
     */
    public function setEvidenceCheckedBy(string $evidenceCheckedBy): self
    {
        $this->initialized['evidenceCheckedBy'] = true;
        $this->evidenceCheckedBy = $evidenceCheckedBy;
        return $this;
    }
    /**
     * @return string
     */
    public function getTrustFrameworkVersion(): string
    {
        return $this->trustFrameworkVersion;
    }
    /**
     * @param string $trustFrameworkVersion
     *
     * @return self
     */
    public function setTrustFrameworkVersion(string $trustFrameworkVersion): self
    {
        $this->initialized['trustFrameworkVersion'] = true;
        $this->trustFrameworkVersion = $trustFrameworkVersion;
        return $this;
    }
    /**
     * @return bool
     */
    public function getSupplementaryCodeCompliant(): bool
    {
        return $this->supplementaryCodeCompliant;
    }
    /**
     * @param bool $supplementaryCodeCompliant
     *
     * @return self
     */
    public function setSupplementaryCodeCompliant(bool $supplementaryCodeCompliant): self
    {
        $this->initialized['supplementaryCodeCompliant'] = true;
        $this->supplementaryCodeCompliant = $supplementaryCodeCompliant;
        return $this;
    }
    /**
     * @return string
     */
    public function getRegistrationEntry(): string
    {
        return $this->registrationEntry;
    }
    /**
     * @param string $registrationEntry
     *
     * @return self
     */
    public function setRegistrationEntry(string $registrationEntry): self
    {
        $this->initialized['registrationEntry'] = true;
        $this->registrationEntry = $registrationEntry;
        return $this;
    }
    public function definedProperties(): array
    {
        return ['checkType' => ['check_type', 'getCheckType', 'setCheckType'], 'identityVerified' => ['identity_verified', 'getIdentityVerified', 'setIdentityVerified'], 'dateOfIdentityCheck' => ['date_of_identity_check', 'getDateOfIdentityCheck', 'setDateOfIdentityCheck'], 'addressVerified' => ['address_verified', 'getAddressVerified', 'setAddressVerified'], 'dateOfAddressCheck' => ['date_of_address_check', 'getDateOfAddressCheck', 'setDateOfAddressCheck'], 'evidenceCheckedBy' => ['evidence_checked_by', 'getEvidenceCheckedBy', 'setEvidenceCheckedBy'], 'trustFrameworkVersion' => ['trust_framework_version', 'getTrustFrameworkVersion', 'setTrustFrameworkVersion'], 'supplementaryCodeCompliant' => ['supplementary_code_compliant', 'getSupplementaryCodeCompliant', 'setSupplementaryCodeCompliant'], 'registrationEntry' => ['registration_entry', 'getRegistrationEntry', 'setRegistrationEntry']];
    }
}