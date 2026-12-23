<?php

namespace Venne\OpenAPI\Model;

class RiskCheckEnrichmentReports
{
    /**
     * The `OFFICIAL_RECORDS` result.
     *
     * @var RiskCheckOfficialRecordsReport
     */
    public RiskCheckOfficialRecordsReport $officialRecords;
    /**
     * The `AML` result.
     *
     * @var RiskCheckAmlReport
     */
    public RiskCheckAmlReport $aml;
    /**
     * The `ADVERSE_MEDIA` result.
     *
     * @var RiskCheckAdverseMediaReport
     */
    public RiskCheckAdverseMediaReport $adverseMedia;
}