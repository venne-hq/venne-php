<?php

namespace Venne\OpenAPI\Model;

class OfficialRecordsReport
{
    /**
     * @var string
     */
    public string $state;
    /**
     * @var OfficialRecordsReportChecks
     */
    public OfficialRecordsReportChecks $checks;
}