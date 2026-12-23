<?php

namespace Venne\OpenAPI\Model;

class RiskCheckThresholds
{
    /**
     * The match confidence, from 0 to 100, at or above which an entry on a list failed `AML`.
     *
     * @var float
     */
    public float $aml;
}