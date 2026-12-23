<?php

namespace Venne\OpenAPI\Model;

use Venne\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Venne\OpenAPI\Runtime\AdditionalPropertiesInterface;
class OnlineFootprintChecksAnyOf0 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var CheckResult
     */
    public CheckResult $pHONESCORE;
    /**
     * @var CheckResult
     */
    public CheckResult $eMAILSCORE;
    public function definedProperties(): array
    {
        return ['pHONESCORE' => 'PHONE_SCORE', 'eMAILSCORE' => 'EMAIL_SCORE'];
    }
}