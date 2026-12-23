<?php

namespace Venne\OpenAPI\Model;

class AmlAlertResponse
{
    /**
     * The ID of the alert, prefixed with `alr_`.
     *
     * @var string
     */
    public string $id;
    /**
     * Always `AML` for this kind of alert.
     *
     * @var string
     */
    public string $source;
    /**
     * | Value | Meaning |
     * |---|---|
     * | `NEW` | Nobody has reviewed the alert yet. |
     * | `REVIEWED` | The alert has been reviewed, through the API or the dashboard. |
     *
     * @var string
     */
    public string $status;
    /**
     * The ID of the account the alert is about, prefixed with `acc_`.
     *
     * @var string
     */
    public string $accountId;
    /**
     * The entities that matched when the alert was raised.
     *
     * @var list<AlertMatch>
     */
    public array $matches;
    /**
     * Time at which the alert was raised, in ISO 8601.
     *
     * @var string
     */
    public string $createdAt;
    /**
     * Time at which the alert was reviewed, in ISO 8601. `null` when it hasn't been reviewed.
     *
     * @var string|null
     */
    public ?string $reviewedAt;
}