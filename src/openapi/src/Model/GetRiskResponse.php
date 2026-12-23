<?php

namespace Venne\OpenAPI\Model;

class GetRiskResponse
{
    /**
     * Unique identifier for this risk assessment.
     *
     * @var string
     */
    public string $id;
    /**
     * The team that performed this assessment.
     *
     * @var string
     */
    public string $teamId;
    /**
     * The optional enrichment checks that were requested alongside Radar, as sent. `"CREDIT_BUREAU"` is deprecated.
     *
     * @var list<string>
     */
    public array $enrichments;
    /**
     * @var string
     */
    public string $firstName;
    /**
     * @var string
     */
    public string $lastName;
    /**
     * The address that was submitted, or null if none was provided.
     *
     * @var PublicAddressV2|null
     */
    public ?PublicAddressV2 $address;
    /**
     * Date of birth in YYYY-MM-DD format.
     *
     * @var string
     */
    public string $dateOfBirth;
    /**
     * Email address used as the primary Radar matching key.
     *
     * @var string
     */
    public string $email;
    /**
     * @var string
     */
    public string $phone;
    /**
     * Risk score from 0 (highest risk) to 100 (lowest risk).
     * Derived from the weighted sum of trust and fraud signals detected.
     *
     * @var float
     */
    public float $riskScore;
    /**
     * @var string
     */
    public string $recommendation;
    /**
     * Signals that contributed positively to the risk score.
     *
     * @var list<string>
     */
    public array $trustSignals;
    /**
     * Signals that contributed negatively to the risk score.
     *
     * @var list<string>
     */
    public array $fraudSignals;
    /**
     * @var EnrichmentReports
     */
    public EnrichmentReports $enrichmentReports;
    /**
     * @var RiskMetadata
     */
    public RiskMetadata $metadata;
    /**
     * Whether the check consumed billable credits.
     *
     * @var bool
     */
    public bool $billable;
    /**
     * When ongoing AML monitoring was enabled (ISO 8601), or `null` if not active. See [Alerts API](/api/v1/toggle-alerts).
     *
     * @var string|null
     */
    public ?string $alertsEnabledAt;
    /**
     * ISO 8601 timestamp of when this risk assessment was created.
     *
     * @var string
     */
    public string $createdAt;
}