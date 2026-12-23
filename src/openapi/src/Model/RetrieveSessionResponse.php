<?php

namespace Venne\OpenAPI\Model;

class RetrieveSessionResponse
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
     * See [How verification sessions work](/verification-sessions).
     * 
     * | Value | Meaning |
     * |---|---|
     * | `IN_PROGRESS` | The person hasn't finished the flow. |
     * | `PROCESSING` | The person has finished, and the result isn't ready yet. |
     * | `VERIFIED` | The person was verified. |
     * | `REVIEW` | The person couldn't be verified automatically, and the session needs your team's decision. It stays `REVIEW` after you [review it](/api/v2/review-verification-session), with your decision in `review_outcome`. |
     * | `CANCELLED` | The session was cancelled before the person finished. |
     * | `LOCKED_OUT` | The person failed a step too many times. |
     * | `BLOCKED` | The person was blocked by your team or by Venne. |
     * | `EXPIRED` | The session expired before the person finished. |
     *
     * @var string
     */
    protected $status;
    /**
     * The ID of the flow the person follows.
     *
     * @var string
     */
    protected $flowId;
    /**
     * The identity profile the flow is certified to. `null` unless the flow is certified.
     *
     * @var string|null
     */
    protected $identityProfile;
    /**
     * The ID of the session's account, prefixed with `acc_`. See [Create a verification session](/api/v2/create-verification-session).
     *
     * @var string
     */
    protected $accountId;
    /**
     * Your own reference for the session.
     *
     * @var string|null
     */
    protected $referenceId;
    /**
     * A person's details. Each is `null` when it wasn't collected.
     *
     * @var SessionPersonDetails
     */
    protected $requestedDetails;
    /**
     * A person's details. Each is `null` when it wasn't collected.
     *
     * @var SessionPersonDetails
     */
    protected $verifiedOutputs;
    /**
     * Where the person is sent when they finish, by outcome. `null` uses the flow's URL.
     *
     * @var RetrieveSessionRedirectUrls
     */
    protected $redirectUrls;
    /**
     * Your team's decision on a session in `REVIEW`. `null` until you decide.
     *
     * @var string|null
     */
    protected $reviewOutcome;
    /**
     * `null` unless the flow is certified.
     *
     * @var RetrieveSessionResponseCertifiedDetails|null
     */
    protected $certifiedDetails;
    /**
     * Each step the person has started, in the order they went through them. Each shows the attempt that passed, or the latest attempt if none has.
     *
     * @var SessionChecks
     */
    protected $checks;
    /**
     * The fraud, sanctions and online footprint signals found for the person.
     *
     * @var SessionRisk
     */
    protected $risk;
    /**
     * The ID of the session's PDF report, prefixed with `art_`. Download it with [Retrieve an artefact](/api/v2/get-artefact). `null` until the session has a result.
     *
     * @var string|null
     */
    protected $report;
    /**
     * @var list<SessionAuditEntry>
     */
    protected $auditTrail;
    /**
     * Time at which the session was created, in ISO 8601.
     *
     * @var string
     */
    protected $createdAt;
    /**
     * Time at which the session last changed, in ISO 8601.
     *
     * @var string
     */
    protected $updatedAt;
    /**
     * Time at which the person finished their steps, in ISO 8601. `null` until they do.
     *
     * @var string|null
     */
    protected $submittedAt;
    /**
     * Time at which the session got its result, in ISO 8601. `null` until it has one.
     *
     * @var string|null
     */
    protected $decidedAt;
    /**
     * Time at which the session expires, in ISO 8601.
     *
     * @var string
     */
    protected $expiresAt;
    /**
     * Only on an erased object, always `true`.
     *
     * @var bool
     */
    protected $deleted;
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
     * See [How verification sessions work](/verification-sessions).
     * 
     * | Value | Meaning |
     * |---|---|
     * | `IN_PROGRESS` | The person hasn't finished the flow. |
     * | `PROCESSING` | The person has finished, and the result isn't ready yet. |
     * | `VERIFIED` | The person was verified. |
     * | `REVIEW` | The person couldn't be verified automatically, and the session needs your team's decision. It stays `REVIEW` after you [review it](/api/v2/review-verification-session), with your decision in `review_outcome`. |
     * | `CANCELLED` | The session was cancelled before the person finished. |
     * | `LOCKED_OUT` | The person failed a step too many times. |
     * | `BLOCKED` | The person was blocked by your team or by Venne. |
     * | `EXPIRED` | The session expired before the person finished. |
     *
     * @return string
     */
    public function getStatus(): string
    {
        return $this->status;
    }
    /**
    * See [How verification sessions work](/verification-sessions).
    
    | Value | Meaning |
    |---|---|
    | `IN_PROGRESS` | The person hasn't finished the flow. |
    | `PROCESSING` | The person has finished, and the result isn't ready yet. |
    | `VERIFIED` | The person was verified. |
    | `REVIEW` | The person couldn't be verified automatically, and the session needs your team's decision. It stays `REVIEW` after you [review it](/api/v2/review-verification-session), with your decision in `review_outcome`. |
    | `CANCELLED` | The session was cancelled before the person finished. |
    | `LOCKED_OUT` | The person failed a step too many times. |
    | `BLOCKED` | The person was blocked by your team or by Venne. |
    | `EXPIRED` | The session expired before the person finished. |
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
     * The ID of the flow the person follows.
     *
     * @return string
     */
    public function getFlowId(): string
    {
        return $this->flowId;
    }
    /**
     * The ID of the flow the person follows.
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
     * The identity profile the flow is certified to. `null` unless the flow is certified.
     *
     * @return string|null
     */
    public function getIdentityProfile(): ?string
    {
        return $this->identityProfile;
    }
    /**
     * The identity profile the flow is certified to. `null` unless the flow is certified.
     *
     * @param string|null $identityProfile
     *
     * @return self
     */
    public function setIdentityProfile(?string $identityProfile): self
    {
        $this->initialized['identityProfile'] = true;
        $this->identityProfile = $identityProfile;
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
     * Your own reference for the session.
     *
     * @return string|null
     */
    public function getReferenceId(): ?string
    {
        return $this->referenceId;
    }
    /**
     * Your own reference for the session.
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
     * A person's details. Each is `null` when it wasn't collected.
     *
     * @return SessionPersonDetails
     */
    public function getRequestedDetails(): SessionPersonDetails
    {
        return $this->requestedDetails;
    }
    /**
     * A person's details. Each is `null` when it wasn't collected.
     *
     * @param SessionPersonDetails $requestedDetails
     *
     * @return self
     */
    public function setRequestedDetails(SessionPersonDetails $requestedDetails): self
    {
        $this->initialized['requestedDetails'] = true;
        $this->requestedDetails = $requestedDetails;
        return $this;
    }
    /**
     * A person's details. Each is `null` when it wasn't collected.
     *
     * @return SessionPersonDetails
     */
    public function getVerifiedOutputs(): SessionPersonDetails
    {
        return $this->verifiedOutputs;
    }
    /**
     * A person's details. Each is `null` when it wasn't collected.
     *
     * @param SessionPersonDetails $verifiedOutputs
     *
     * @return self
     */
    public function setVerifiedOutputs(SessionPersonDetails $verifiedOutputs): self
    {
        $this->initialized['verifiedOutputs'] = true;
        $this->verifiedOutputs = $verifiedOutputs;
        return $this;
    }
    /**
     * Where the person is sent when they finish, by outcome. `null` uses the flow's URL.
     *
     * @return RetrieveSessionRedirectUrls
     */
    public function getRedirectUrls(): RetrieveSessionRedirectUrls
    {
        return $this->redirectUrls;
    }
    /**
     * Where the person is sent when they finish, by outcome. `null` uses the flow's URL.
     *
     * @param RetrieveSessionRedirectUrls $redirectUrls
     *
     * @return self
     */
    public function setRedirectUrls(RetrieveSessionRedirectUrls $redirectUrls): self
    {
        $this->initialized['redirectUrls'] = true;
        $this->redirectUrls = $redirectUrls;
        return $this;
    }
    /**
     * Your team's decision on a session in `REVIEW`. `null` until you decide.
     *
     * @return string|null
     */
    public function getReviewOutcome(): ?string
    {
        return $this->reviewOutcome;
    }
    /**
     * Your team's decision on a session in `REVIEW`. `null` until you decide.
     *
     * @param string|null $reviewOutcome
     *
     * @return self
     */
    public function setReviewOutcome(?string $reviewOutcome): self
    {
        $this->initialized['reviewOutcome'] = true;
        $this->reviewOutcome = $reviewOutcome;
        return $this;
    }
    /**
     * `null` unless the flow is certified.
     *
     * @return RetrieveSessionResponseCertifiedDetails|null
     */
    public function getCertifiedDetails(): ?RetrieveSessionResponseCertifiedDetails
    {
        return $this->certifiedDetails;
    }
    /**
     * `null` unless the flow is certified.
     *
     * @param RetrieveSessionResponseCertifiedDetails|null $certifiedDetails
     *
     * @return self
     */
    public function setCertifiedDetails(?RetrieveSessionResponseCertifiedDetails $certifiedDetails): self
    {
        $this->initialized['certifiedDetails'] = true;
        $this->certifiedDetails = $certifiedDetails;
        return $this;
    }
    /**
     * Each step the person has started, in the order they went through them. Each shows the attempt that passed, or the latest attempt if none has.
     *
     * @return SessionChecks
     */
    public function getChecks(): SessionChecks
    {
        return $this->checks;
    }
    /**
     * Each step the person has started, in the order they went through them. Each shows the attempt that passed, or the latest attempt if none has.
     *
     * @param SessionChecks $checks
     *
     * @return self
     */
    public function setChecks(SessionChecks $checks): self
    {
        $this->initialized['checks'] = true;
        $this->checks = $checks;
        return $this;
    }
    /**
     * The fraud, sanctions and online footprint signals found for the person.
     *
     * @return SessionRisk
     */
    public function getRisk(): SessionRisk
    {
        return $this->risk;
    }
    /**
     * The fraud, sanctions and online footprint signals found for the person.
     *
     * @param SessionRisk $risk
     *
     * @return self
     */
    public function setRisk(SessionRisk $risk): self
    {
        $this->initialized['risk'] = true;
        $this->risk = $risk;
        return $this;
    }
    /**
     * The ID of the session's PDF report, prefixed with `art_`. Download it with [Retrieve an artefact](/api/v2/get-artefact). `null` until the session has a result.
     *
     * @return string|null
     */
    public function getReport(): ?string
    {
        return $this->report;
    }
    /**
     * The ID of the session's PDF report, prefixed with `art_`. Download it with [Retrieve an artefact](/api/v2/get-artefact). `null` until the session has a result.
     *
     * @param string|null $report
     *
     * @return self
     */
    public function setReport(?string $report): self
    {
        $this->initialized['report'] = true;
        $this->report = $report;
        return $this;
    }
    /**
     * @return list<SessionAuditEntry>
     */
    public function getAuditTrail(): array
    {
        return $this->auditTrail;
    }
    /**
     * @param list<SessionAuditEntry> $auditTrail
     *
     * @return self
     */
    public function setAuditTrail(array $auditTrail): self
    {
        $this->initialized['auditTrail'] = true;
        $this->auditTrail = $auditTrail;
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
     * Time at which the session last changed, in ISO 8601.
     *
     * @return string
     */
    public function getUpdatedAt(): string
    {
        return $this->updatedAt;
    }
    /**
     * Time at which the session last changed, in ISO 8601.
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
     * Time at which the person finished their steps, in ISO 8601. `null` until they do.
     *
     * @return string|null
     */
    public function getSubmittedAt(): ?string
    {
        return $this->submittedAt;
    }
    /**
     * Time at which the person finished their steps, in ISO 8601. `null` until they do.
     *
     * @param string|null $submittedAt
     *
     * @return self
     */
    public function setSubmittedAt(?string $submittedAt): self
    {
        $this->initialized['submittedAt'] = true;
        $this->submittedAt = $submittedAt;
        return $this;
    }
    /**
     * Time at which the session got its result, in ISO 8601. `null` until it has one.
     *
     * @return string|null
     */
    public function getDecidedAt(): ?string
    {
        return $this->decidedAt;
    }
    /**
     * Time at which the session got its result, in ISO 8601. `null` until it has one.
     *
     * @param string|null $decidedAt
     *
     * @return self
     */
    public function setDecidedAt(?string $decidedAt): self
    {
        $this->initialized['decidedAt'] = true;
        $this->decidedAt = $decidedAt;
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