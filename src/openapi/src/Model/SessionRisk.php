<?php

namespace Venne\OpenAPI\Model;

class SessionRisk
{
    /**
     * What raised the person's risk. New signals may be added.
     *
     * @var list<string>
     */
    public array $fraudSignals;
    /**
     * What lowered it. New signals may be added.
     *
     * @var list<string>
     */
    public array $trustSignals;
    /**
     * `null` when the flow doesn't screen for AML.
     *
     * @var SessionAmlReport|null
     */
    public ?SessionAmlReport $aml;
    /**
     * `null` when the flow doesn't check the online footprint.
     *
     * @var SessionOnlineFootprintReport|null
     */
    public ?SessionOnlineFootprintReport $onlineFootprint;
}