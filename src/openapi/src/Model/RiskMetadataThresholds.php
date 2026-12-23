<?php

namespace Venne\OpenAPI\Model;

use Venne\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Venne\OpenAPI\Runtime\AdditionalPropertiesInterface;
class RiskMetadataThresholds implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * AML pass/fail threshold (0–100). Default: 96.
     *
     * @var float
     */
    public float $aml;
    /**
     * Online footprint pass/fail threshold (0–100). Default: 50.
     *
     * @var float
     */
    public float $onlineFootprint;
    public function definedProperties(): array
    {
        return ['aml' => 'aml', 'onlineFootprint' => 'online_footprint'];
    }
}