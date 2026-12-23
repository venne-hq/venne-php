<?php

namespace Venne\OpenAPI\Model;

class RiskCheckResponse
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
     * The ID of the risk check, prefixed with `rc_`.
     *
     * @var string
     */
    protected $id;
    /**
     * The ID of the account the risk check ran on, prefixed with `acc_`. To see whether it's monitored, [Retrieve an account](/api/v2/get-account).
     *
     * @var string
     */
    protected $accountId;
    /**
     * Your own reference for this risk check. `null` when you didn't send one.
     *
     * @var string|null
     */
    protected $referenceId;
    /**
     * The person's first name, or given names.
     *
     * @var string
     */
    protected $firstName;
    /**
     * The person's last name.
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
     * The email address the risk check ran with. `null` when it had none.
     *
     * @var string|null
     */
    protected $email;
    /**
     * The phone number the risk check ran with, in E.164 format. `null` when it had none.
     *
     * @var string|null
     */
    protected $phone;
    /**
     * The address the risk check ran with. `null` when it had none.
     *
     * @var RiskCheckResponseAddress|null
     */
    protected $address;
    /**
     * The enrichments the risk check ran.
     *
     * @var list<string>
     */
    protected $enrichments;
    /**
     * The thresholds a risk check ran with.
     *
     * @var RiskCheckThresholds
     */
    protected $thresholds;
    /**
     * A score from 0 to 100. A higher score means lower risk.
     *
     * @var float
     */
    protected $riskScore;
    /**
     * | Value | Meaning |
     * |---|---|
     * | `CLEAR` | Low risk. |
     * | `REVIEW` | Raised risk. Check further before you go ahead. |
     * | `REJECT` | High risk. The identity is likely fraudulent. |
     *
     * @var string
     */
    protected $recommendation;
    /**
     * The signals that raised `risk_score`. New signals may be added.
     *
     * @var list<string>
     */
    protected $trustSignals;
    /**
     * The signals that lowered `risk_score`. New signals may be added.
     *
     * @var list<string>
     */
    protected $fraudSignals;
    /**
     * The enrichments' results. `null` when no enrichment ran.
     *
     * @var RiskCheckResponseEnrichmentReports|null
     */
    protected $enrichmentReports;
    /**
     * Time at which the risk check was created, in ISO 8601.
     *
     * @var string
     */
    protected $createdAt;
    /**
     * Only on an erased object, always `true`.
     *
     * @var bool
     */
    protected $deleted;
    /**
     * The ID of the risk check, prefixed with `rc_`.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * The ID of the risk check, prefixed with `rc_`.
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
     * The ID of the account the risk check ran on, prefixed with `acc_`. To see whether it's monitored, [Retrieve an account](/api/v2/get-account).
     *
     * @return string
     */
    public function getAccountId(): string
    {
        return $this->accountId;
    }
    /**
     * The ID of the account the risk check ran on, prefixed with `acc_`. To see whether it's monitored, [Retrieve an account](/api/v2/get-account).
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
     * Your own reference for this risk check. `null` when you didn't send one.
     *
     * @return string|null
     */
    public function getReferenceId(): ?string
    {
        return $this->referenceId;
    }
    /**
     * Your own reference for this risk check. `null` when you didn't send one.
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
     * The person's first name, or given names.
     *
     * @return string
     */
    public function getFirstName(): string
    {
        return $this->firstName;
    }
    /**
     * The person's first name, or given names.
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
     * The person's last name.
     *
     * @return string
     */
    public function getLastName(): string
    {
        return $this->lastName;
    }
    /**
     * The person's last name.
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
     * The email address the risk check ran with. `null` when it had none.
     *
     * @return string|null
     */
    public function getEmail(): ?string
    {
        return $this->email;
    }
    /**
     * The email address the risk check ran with. `null` when it had none.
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
     * The phone number the risk check ran with, in E.164 format. `null` when it had none.
     *
     * @return string|null
     */
    public function getPhone(): ?string
    {
        return $this->phone;
    }
    /**
     * The phone number the risk check ran with, in E.164 format. `null` when it had none.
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
     * The address the risk check ran with. `null` when it had none.
     *
     * @return RiskCheckResponseAddress|null
     */
    public function getAddress(): ?RiskCheckResponseAddress
    {
        return $this->address;
    }
    /**
     * The address the risk check ran with. `null` when it had none.
     *
     * @param RiskCheckResponseAddress|null $address
     *
     * @return self
     */
    public function setAddress(?RiskCheckResponseAddress $address): self
    {
        $this->initialized['address'] = true;
        $this->address = $address;
        return $this;
    }
    /**
     * The enrichments the risk check ran.
     *
     * @return list<string>
     */
    public function getEnrichments(): array
    {
        return $this->enrichments;
    }
    /**
     * The enrichments the risk check ran.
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
     * The thresholds a risk check ran with.
     *
     * @return RiskCheckThresholds
     */
    public function getThresholds(): RiskCheckThresholds
    {
        return $this->thresholds;
    }
    /**
     * The thresholds a risk check ran with.
     *
     * @param RiskCheckThresholds $thresholds
     *
     * @return self
     */
    public function setThresholds(RiskCheckThresholds $thresholds): self
    {
        $this->initialized['thresholds'] = true;
        $this->thresholds = $thresholds;
        return $this;
    }
    /**
     * A score from 0 to 100. A higher score means lower risk.
     *
     * @return float
     */
    public function getRiskScore(): float
    {
        return $this->riskScore;
    }
    /**
     * A score from 0 to 100. A higher score means lower risk.
     *
     * @param float $riskScore
     *
     * @return self
     */
    public function setRiskScore(float $riskScore): self
    {
        $this->initialized['riskScore'] = true;
        $this->riskScore = $riskScore;
        return $this;
    }
    /**
     * | Value | Meaning |
     * |---|---|
     * | `CLEAR` | Low risk. |
     * | `REVIEW` | Raised risk. Check further before you go ahead. |
     * | `REJECT` | High risk. The identity is likely fraudulent. |
     *
     * @return string
     */
    public function getRecommendation(): string
    {
        return $this->recommendation;
    }
    /**
    * | Value | Meaning |
    |---|---|
    | `CLEAR` | Low risk. |
    | `REVIEW` | Raised risk. Check further before you go ahead. |
    | `REJECT` | High risk. The identity is likely fraudulent. |
    *
    * @param string $recommendation
    *
    * @return self
    */
    public function setRecommendation(string $recommendation): self
    {
        $this->initialized['recommendation'] = true;
        $this->recommendation = $recommendation;
        return $this;
    }
    /**
     * The signals that raised `risk_score`. New signals may be added.
     *
     * @return list<string>
     */
    public function getTrustSignals(): array
    {
        return $this->trustSignals;
    }
    /**
     * The signals that raised `risk_score`. New signals may be added.
     *
     * @param list<string> $trustSignals
     *
     * @return self
     */
    public function setTrustSignals(array $trustSignals): self
    {
        $this->initialized['trustSignals'] = true;
        $this->trustSignals = $trustSignals;
        return $this;
    }
    /**
     * The signals that lowered `risk_score`. New signals may be added.
     *
     * @return list<string>
     */
    public function getFraudSignals(): array
    {
        return $this->fraudSignals;
    }
    /**
     * The signals that lowered `risk_score`. New signals may be added.
     *
     * @param list<string> $fraudSignals
     *
     * @return self
     */
    public function setFraudSignals(array $fraudSignals): self
    {
        $this->initialized['fraudSignals'] = true;
        $this->fraudSignals = $fraudSignals;
        return $this;
    }
    /**
     * The enrichments' results. `null` when no enrichment ran.
     *
     * @return RiskCheckResponseEnrichmentReports|null
     */
    public function getEnrichmentReports(): ?RiskCheckResponseEnrichmentReports
    {
        return $this->enrichmentReports;
    }
    /**
     * The enrichments' results. `null` when no enrichment ran.
     *
     * @param RiskCheckResponseEnrichmentReports|null $enrichmentReports
     *
     * @return self
     */
    public function setEnrichmentReports(?RiskCheckResponseEnrichmentReports $enrichmentReports): self
    {
        $this->initialized['enrichmentReports'] = true;
        $this->enrichmentReports = $enrichmentReports;
        return $this;
    }
    /**
     * Time at which the risk check was created, in ISO 8601.
     *
     * @return string
     */
    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }
    /**
     * Time at which the risk check was created, in ISO 8601.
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