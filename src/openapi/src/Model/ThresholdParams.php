<?php

namespace Venne\OpenAPI\Model;

class ThresholdParams
{
    /**
     * The match confidence, from 0 to 100, at or above which an entry on a list fails `AML`. A lower value is stricter.
     *
     * @var float
     */
    public float $aml = 96.0;
}