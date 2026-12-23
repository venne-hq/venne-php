<?php

namespace Venne\OpenAPI\Model;

class RetrieveSessionResponse
{
    /**
     * The ID of the verification session, prefixed with `vs_`.
     *
     * @var string
     */
    public string $id;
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
    public string $status;
    /**
     * The ID of the flow the person follows.
     *
     * @var string
     */
    public string $flowId;
    /**
     * The identity profile the flow is certified to. `null` unless the flow is certified.
     *
     * @var string|null
     */
    public ?string $identityProfile;
    /**
     * The ID of the session's account, prefixed with `acc_`. See [Create a verification session](/api/v2/create-verification-session).
     *
     * @var string
     */
    public string $accountId;
    /**
     * Your own reference for the session.
     *
     * @var string|null
     */
    public ?string $referenceId;
    /**
     * A person's details. Each is `null` when it wasn't collected.
     *
     * @var SessionPersonDetails
     */
    public SessionPersonDetails $requestedDetails;
    /**
     * A person's details. Each is `null` when it wasn't collected.
     *
     * @var SessionPersonDetails
     */
    public SessionPersonDetails $verifiedOutputs;
    /**
     * Where the person is sent when they finish, by outcome. `null` uses the flow's URL.
     *
     * @var RetrieveSessionRedirectUrls
     */
    public RetrieveSessionRedirectUrls $redirectUrls;
    /**
     * Your team's decision on a session in `REVIEW`. `null` until you decide.
     *
     * @var string|null
     */
    public ?string $reviewOutcome;
    /**
     * `null` unless the flow is certified.
     *
     * @var SessionCertifiedDetails|null
     */
    public ?SessionCertifiedDetails $certifiedDetails;
    /**
     * Each step the person has started, in the order they went through them. Each shows the attempt that passed, or the latest attempt if none has.
     *
     * @var SessionChecks
     */
    public SessionChecks $checks;
    /**
     * The fraud, sanctions and online footprint signals found for the person.
     *
     * @var SessionRisk
     */
    public SessionRisk $risk;
    /**
     * The ID of the session's PDF report, prefixed with `art_`. Download it with [Retrieve an artefact](/api/v2/get-artefact). `null` until the session has a result.
     *
     * @var string|null
     */
    public ?string $report;
    /**
     * @var list<SessionAuditEntry>
     */
    public array $auditTrail;
    /**
     * Time at which the session was created, in ISO 8601.
     *
     * @var string
     */
    public string $createdAt;
    /**
     * Time at which the session last changed, in ISO 8601.
     *
     * @var string
     */
    public string $updatedAt;
    /**
     * Time at which the person finished their steps, in ISO 8601. `null` until they do.
     *
     * @var string|null
     */
    public ?string $submittedAt;
    /**
     * Time at which the session got its result, in ISO 8601. `null` until it has one.
     *
     * @var string|null
     */
    public ?string $decidedAt;
    /**
     * Time at which the session expires, in ISO 8601.
     *
     * @var string
     */
    public string $expiresAt;
    /**
     * Only on an erased object, always `true`.
     *
     * @var bool
     */
    public bool $deleted;
}