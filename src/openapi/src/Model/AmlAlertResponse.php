<?php

namespace Venne\OpenAPI\Model;

class AmlAlertResponse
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
     * Always `AML` for this kind of alert.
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
     * The entities that matched when the alert was raised.
     *
     * @var list<AlertMatch>
     */
    protected $matches;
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
     * Always `AML` for this kind of alert.
     *
     * @return string
     */
    public function getSource(): string
    {
        return $this->source;
    }
    /**
     * Always `AML` for this kind of alert.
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
     * The entities that matched when the alert was raised.
     *
     * @return list<AlertMatch>
     */
    public function getMatches(): array
    {
        return $this->matches;
    }
    /**
     * The entities that matched when the alert was raised.
     *
     * @param list<AlertMatch> $matches
     *
     * @return self
     */
    public function setMatches(array $matches): self
    {
        $this->initialized['matches'] = true;
        $this->matches = $matches;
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