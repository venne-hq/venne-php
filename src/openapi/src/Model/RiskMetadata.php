<?php

namespace Venne\OpenAPI\Model;

class RiskMetadata
{
    /**
     * Effective score thresholds used for the optional enrichment checks.
     *
     * @var RiskMetadataThresholds
     */
    public RiskMetadataThresholds $thresholds;
}