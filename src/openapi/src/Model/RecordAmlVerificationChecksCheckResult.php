<?php

namespace Venne\OpenAPI\Model;

use Venne\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Venne\OpenAPI\Runtime\AdditionalPropertiesInterface;
class RecordAmlVerificationChecksCheckResult implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var CheckResult
     */
    public CheckResult $aMLSANCTIONSCHECK;
    public function definedProperties(): array
    {
        return ['aMLSANCTIONSCHECK' => 'AML_SANCTIONS_CHECK'];
    }
}