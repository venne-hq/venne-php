<?php

namespace Venne\OpenAPI\Model;

class MonitorAccountRequest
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
     * Whether to monitor the account. `true` needs Alerts.
     *
     * @var bool
     */
    protected $enabled;
    /**
     * Whether to monitor the account. `true` needs Alerts.
     *
     * @return bool
     */
    public function getEnabled(): bool
    {
        return $this->enabled;
    }
    /**
     * Whether to monitor the account. `true` needs Alerts.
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
}