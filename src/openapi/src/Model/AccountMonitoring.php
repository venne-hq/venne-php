<?php

namespace Venne\OpenAPI\Model;

class AccountMonitoring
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
     * Whether the account is monitored. Always `false` when the account is closed, its monitoring is waiting for details, or your plan doesn't include Alerts.
     *
     * @var bool
     */
    protected $enabled;
    /**
     * Time at which monitoring was turned on, in ISO 8601. `null` when the account isn't monitored.
     *
     * @var string|null
     */
    protected $enabledAt;
    /**
     * The details monitoring is waiting for. Monitoring turns on once you add them with [Update an account](/api/v2/update-account). `null` unless monitoring is waiting.
     *
     * @var list<string>|null
     */
    protected $pendingDetails;
    /**
     * Whether the account is monitored. Always `false` when the account is closed, its monitoring is waiting for details, or your plan doesn't include Alerts.
     *
     * @return bool
     */
    public function getEnabled(): bool
    {
        return $this->enabled;
    }
    /**
     * Whether the account is monitored. Always `false` when the account is closed, its monitoring is waiting for details, or your plan doesn't include Alerts.
     *
     * @param bool $enabled
     *
     * @return self
     */
    public function setEnabled(bool $enabled): self
    {
        $this->initialized['enabled'] = true;
        $this->enabled = $enabled;
        return $this;
    }
    /**
     * Time at which monitoring was turned on, in ISO 8601. `null` when the account isn't monitored.
     *
     * @return string|null
     */
    public function getEnabledAt(): ?string
    {
        return $this->enabledAt;
    }
    /**
     * Time at which monitoring was turned on, in ISO 8601. `null` when the account isn't monitored.
     *
     * @param string|null $enabledAt
     *
     * @return self
     */
    public function setEnabledAt(?string $enabledAt): self
    {
        $this->initialized['enabledAt'] = true;
        $this->enabledAt = $enabledAt;
        return $this;
    }
    /**
     * The details monitoring is waiting for. Monitoring turns on once you add them with [Update an account](/api/v2/update-account). `null` unless monitoring is waiting.
     *
     * @return list<string>|null
     */
    public function getPendingDetails(): ?array
    {
        return $this->pendingDetails;
    }
    /**
     * The details monitoring is waiting for. Monitoring turns on once you add them with [Update an account](/api/v2/update-account). `null` unless monitoring is waiting.
     *
     * @param list<string>|null $pendingDetails
     *
     * @return self
     */
    public function setPendingDetails(?array $pendingDetails): self
    {
        $this->initialized['pendingDetails'] = true;
        $this->pendingDetails = $pendingDetails;
        return $this;
    }
}