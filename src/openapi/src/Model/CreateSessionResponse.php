<?php

namespace Venne\OpenAPI\Model;

class CreateSessionResponse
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
     * The ID of the verification session, prefixed with `vs_`.
     *
     * @var string
     */
    protected $id;
    /**
     * The ID of the flow the person will follow.
     *
     * @var string
     */
    protected $flowId;
    /**
     * The ID of the session's account, prefixed with `acc_`. See [Create a verification session](/api/v2/create-verification-session).
     *
     * @var string
     */
    protected $accountId;
    /**
     * Your own reference for this session, such as a user ID, to match it with your records.
     *
     * @var string|null
     */
    protected $referenceId;
    /**
     * The hosted page where the person completes the flow. Send them to it.
     *
     * @var string
     */
    protected $url;
    /**
     * Time at which the session was created, in ISO 8601.
     *
     * @var string
     */
    protected $createdAt;
    /**
     * Time at which the session expires, in ISO 8601.
     *
     * @var string
     */
    protected $expiresAt;
    /**
     * The ID of the verification session, prefixed with `vs_`.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * The ID of the verification session, prefixed with `vs_`.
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
     * The ID of the session's account, prefixed with `acc_`. See [Create a verification session](/api/v2/create-verification-session).
     *
     * @return string
     */
    public function getAccountId(): string
    {
        return $this->accountId;
    }
    /**
     * The ID of the session's account, prefixed with `acc_`. See [Create a verification session](/api/v2/create-verification-session).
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
     * Your own reference for this session, such as a user ID, to match it with your records.
     *
     * @return string|null
     */
    public function getReferenceId(): ?string
    {
        return $this->referenceId;
    }
    /**
     * Your own reference for this session, such as a user ID, to match it with your records.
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
     * The hosted page where the person completes the flow. Send them to it.
     *
     * @return string
     */
    public function getUrl(): string
    {
        return $this->url;
    }
    /**
     * The hosted page where the person completes the flow. Send them to it.
     *
     * @param string $url
     *
     * @return self
     */
    public function setUrl(string $url): self
    {
        $this->initialized['url'] = true;
        $this->url = $url;
        return $this;
    }
    /**
     * Time at which the session was created, in ISO 8601.
     *
     * @return string
     */
    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }
    /**
     * Time at which the session was created, in ISO 8601.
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
     * Time at which the session expires, in ISO 8601.
     *
     * @return string
     */
    public function getExpiresAt(): string
    {
        return $this->expiresAt;
    }
    /**
     * Time at which the session expires, in ISO 8601.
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