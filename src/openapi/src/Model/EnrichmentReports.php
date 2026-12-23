<?php

namespace Venne\OpenAPI\Model;

class EnrichmentReports
{
    /**
     * @var OfficialRecordsReport
     */
    public OfficialRecordsReport $officialRecords;
    /**
     * @var OfficialRecordsReport
     */
    public OfficialRecordsReport $creditBureau;
    /**
     * @var OnlineFootprintVerificationReport
     */
    public OnlineFootprintVerificationReport $onlineFootprint;
    /**
     * @var AmlVerificationReport
     */
    public AmlVerificationReport $aml;
    /**
     * @var AdverseMediaRiskReport
     */
    public AdverseMediaRiskReport $adverseMedia;
}