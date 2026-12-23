<?php

namespace Venne\OpenAPI\Model;

use Venne\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Venne\OpenAPI\Runtime\AdditionalPropertiesInterface;
class OfficialRecordsReportChecks implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var CheckResult
     */
    public CheckResult $rESIDENCYMATCH;
    /**
     * @var CheckResult
     */
    public CheckResult $iDENTITYMATCH;
    public function definedProperties(): array
    {
        return ['rESIDENCYMATCH' => 'RESIDENCY_MATCH', 'iDENTITYMATCH' => 'IDENTITY_MATCH'];
    }
}