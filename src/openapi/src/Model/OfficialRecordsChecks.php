<?php

namespace Venne\OpenAPI\Model;

class OfficialRecordsChecks
{
    /**
     * One official records check.
     *
     * @var OfficialRecordsStepCheck
     */
    public OfficialRecordsStepCheck $identityMatch;
    /**
     * One official records check.
     *
     * @var OfficialRecordsStepCheck
     */
    public OfficialRecordsStepCheck $residencyMatch;
}