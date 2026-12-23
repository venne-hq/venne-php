<?php

namespace Venne\OpenAPI\Model;

class AccountMonitoring
{
    /**
     * Whether the account is monitored. Always `false` when the account is closed, its monitoring is waiting for details, or your plan doesn't include Alerts.
     *
     * @var bool
     */
    public bool $enabled;
    /**
     * Time at which monitoring was turned on, in ISO 8601. `null` when the account isn't monitored.
     *
     * @var string|null
     */
    public ?string $enabledAt;
    /**
     * The details monitoring is waiting for. Monitoring turns on once you add them with [Update an account](/api/v2/update-account). `null` unless monitoring is waiting.
     *
     * @var list<string>|null
     */
    public ?array $pendingDetails;
}