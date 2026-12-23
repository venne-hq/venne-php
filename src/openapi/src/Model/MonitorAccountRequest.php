<?php

namespace Venne\OpenAPI\Model;

class MonitorAccountRequest
{
    /**
     * Whether to monitor the account. `true` needs Alerts.
     *
     * @var bool
     */
    public bool $enabled;
}