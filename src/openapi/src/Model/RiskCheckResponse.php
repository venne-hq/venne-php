<?php

namespace Venne\OpenAPI\Model;

class RiskCheckResponse
{
    /**
     * The ID of the risk check, prefixed with `rc_`.
     *
     * @var string
     */
    public string $id;
    /**
     * The ID of the account the risk check ran on, prefixed with `acc_`. To see whether it's monitored, [Retrieve an account](/api/v2/get-account).
     *
     * @var string
     */
    public string $accountId;
    /**
     * Your own reference for this risk check. `null` when you didn't send one.
     *
     * @var string|null
     */
    public ?string $referenceId;
    /**
     * The person's first name, or given names.
     *
     * @var string
     */
    public string $firstName;
    /**
     * The person's last name.
     *
     * @var string
     */
    public string $lastName;
    /**
     * The person's date of birth, in `YYYY-MM-DD` format.
     *
     * @var string
     */
    public string $dateOfBirth;
    /**
     * The email address the risk check ran with. `null` when it had none.
     *
     * @var string|null
     */
    public ?string $email;
    /**
     * The phone number the risk check ran with, in E.164 format. `null` when it had none.
     *
     * @var string|null
     */
    public ?string $phone;
    /**
     * The address the risk check ran with. `null` when it had none.
     *
     * @var PublicAddress|null
     */
    public ?PublicAddress $address;
    /**
     * The enrichments the risk check ran.
     *
     * @var list<string>
     */
    public array $enrichments;
    /**
     * The thresholds a risk check ran with.
     *
     * @var RiskCheckThresholds
     */
    public RiskCheckThresholds $thresholds;
    /**
     * A score from 0 to 100. A higher score means lower risk.
     *
     * @var float
     */
    public float $riskScore;
    /**
     * | Value | Meaning |
     * |---|---|
     * | `CLEAR` | Low risk. |
     * | `REVIEW` | Raised risk. Check further before you go ahead. |
     * | `REJECT` | High risk. The identity is likely fraudulent. |
     *
     * @var string
     */
    public string $recommendation;
    /**
     * The signals that raised `risk_score`. New signals may be added.
     *
     * @var list<string>
     */
    public array $trustSignals;
    /**
     * The signals that lowered `risk_score`. New signals may be added.
     *
     * @var list<string>
     */
    public array $fraudSignals;
    /**
     * The enrichments' results. `null` when no enrichment ran.
     *
     * @var RiskCheckEnrichmentReports|null
     */
    public ?RiskCheckEnrichmentReports $enrichmentReports;
    /**
     * Time at which the risk check was created, in ISO 8601.
     *
     * @var string
     */
    public string $createdAt;
    /**
     * Only on an erased object, always `true`.
     *
     * @var bool
     */
    public bool $deleted;
}