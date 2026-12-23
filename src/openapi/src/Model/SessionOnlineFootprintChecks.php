<?php

namespace Venne\OpenAPI\Model;

class SessionOnlineFootprintChecks
{
    /**
     * One online footprint score.
     *
     * @var SessionOnlineFootprintCheck
     */
    public SessionOnlineFootprintCheck $emailScore;
    /**
     * One online footprint score.
     *
     * @var SessionOnlineFootprintCheck
     */
    public SessionOnlineFootprintCheck $phoneScore;
}