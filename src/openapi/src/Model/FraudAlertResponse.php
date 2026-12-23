<?php

namespace Venne\OpenAPI\Model;

class FraudAlertResponse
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
     * The ID of the alert, prefixed with `alr_`.
     *
     * @var string
     */
    protected $id;
    /**
     * Always `FRAUD` for this kind of alert.
     *
     * @var string
     */
    protected $source;
    /**
     * | Value | Meaning |
     * |---|---|
     * | `NEW` | Nobody has reviewed the alert yet. |
     * | `REVIEWED` | The alert has been reviewed, through the API or the dashboard. |
     *
     * @var string
     */
    protected $status;
    /**
     * The ID of the account the alert is about, prefixed with `acc_`.
     *
     * @var string
     */
    protected $accountId;
    /**
     * The details that matched the blocked person.
     *
     * @var list<string>
     */
    protected $matchedOn;
    /**
     * Time at which the alert was raised, in ISO 8601.
     *
     * @var string
     */
    protected $createdAt;
    /**
     * Time at which the alert was reviewed, in ISO 8601. `null` when it hasn't been reviewed.
     *
     * @var string|null
     */
    protected $reviewedAt;
    /**
     * The ID of the alert, prefixed with `alr_`.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * The ID of the alert, prefixed with `alr_`.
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
     * Always `FRAUD` for this kind of alert.
     *
     * @return string
     */
    public function getSource(): string
    {
        return $this->source;
    }
    /**
     * Always `FRAUD` for this kind of alert.
     *
     * @param string $source
     *
     * @return self
     */
    public function setSource(string $source): self
    {
        $this->initialized['source'] = true;
        $this->source = $source;
        return $this;
    }
    /**
     * | Value | Meaning |
     * |---|---|
     * | `NEW` | Nobody has reviewed the alert yet. |
     * | `REVIEWED` | The alert has been reviewed, through the API or the dashboard. |
     *
     * @return string
     */
    public function getStatus(): string
    {
        return $this->status;
    }
    /**
    * | Value | Meaning |
    |---|---|
    | `NEW` | Nobody has reviewed the alert yet. |
    | `REVIEWED` | The alert has been reviewed, through the API or the dashboard. |
    *
    * @param string $status
    *
    * @return self
    */
    public function setStatus(string $status): self
    {
        $this->initialized['status'] = true;
        $this->status = $status;
        return $this;
    }
    /**
     * The ID of the account the alert is about, prefixed with `acc_`.
     *
     * @return string
     */
    public function getAccountId(): string
    {
        return $this->accountId;
    }
    /**
     * The ID of the account the alert is about, prefixed with `acc_`.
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
     * The details that matched the blocked person.
     *
     * @return list<string>
     */
    public function getMatchedOn(): array
    {
        return $this->matchedOn;
    }
    /**
     * The details that matched the blocked person.
     *
     * @param list<string> $matchedOn
     *
     * @return self
     */
    public function setMatchedOn(array $matchedOn): self
    {
        $this->initialized['matchedOn'] = true;
        $this->matchedOn = $matchedOn;
        return $this;
    }
    /**
     * Time at which the alert was raised, in ISO 8601.
     *
     * @return string
     */
    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }
    /**
     * Time at which the alert was raised, in ISO 8601.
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
     * Time at which the alert was reviewed, in ISO 8601. `null` when it hasn't been reviewed.
     *
     * @return string|null
     */
    public function getReviewedAt(): ?string
    {
        return $this->reviewedAt;
    }
    /**
     * Time at which the alert was reviewed, in ISO 8601. `null` when it hasn't been reviewed.
     *
     * @param string|null $reviewedAt
     *
     * @return self
     */
    public function setReviewedAt(?string $reviewedAt): self
    {
        $this->initialized['reviewedAt'] = true;
        $this->reviewedAt = $reviewedAt;
        return $this;
    }
}