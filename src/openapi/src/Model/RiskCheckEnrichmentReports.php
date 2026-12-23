<?php

namespace Venne\OpenAPI\Model;

class RiskCheckEnrichmentReports
{
    /**
     * @var array
     */
    protected $initialized = [];
    public function isInitialized($property): bool
    {
        return array_key_exists($property, $this->initialized);
    }
    /**
     * The `OFFICIAL_RECORDS` result.
     *
     * @var RiskCheckOfficialRecordsReport
     */
    protected $officialRecords;
    /**
     * The `AML` result.
     *
     * @var RiskCheckAmlReport
     */
    protected $aml;
    /**
     * The `ADVERSE_MEDIA` result.
     *
     * @var RiskCheckAdverseMediaReport
     */
    protected $adverseMedia;
    /**
     * The `OFFICIAL_RECORDS` result.
     *
     * @return RiskCheckOfficialRecordsReport
     */
    public function getOfficialRecords(): RiskCheckOfficialRecordsReport
    {
        return $this->officialRecords;
    }
    /**
     * The `OFFICIAL_RECORDS` result.
     *
     * @param RiskCheckOfficialRecordsReport $officialRecords
     *
     * @return self
     */
    public function setOfficialRecords(RiskCheckOfficialRecordsReport $officialRecords): self
    {
        $this->initialized['officialRecords'] = true;
        $this->officialRecords = $officialRecords;
        return $this;
    }
    /**
     * The `AML` result.
     *
     * @return RiskCheckAmlReport
     */
    public function getAml(): RiskCheckAmlReport
    {
        return $this->aml;
    }
    /**
     * The `AML` result.
     *
     * @param RiskCheckAmlReport $aml
     *
     * @return self
     */
    public function setAml(RiskCheckAmlReport $aml): self
    {
        $this->initialized['aml'] = true;
        $this->aml = $aml;
        return $this;
    }
    /**
     * The `ADVERSE_MEDIA` result.
     *
     * @return RiskCheckAdverseMediaReport
     */
    public function getAdverseMedia(): RiskCheckAdverseMediaReport
    {
        return $this->adverseMedia;
    }
    /**
     * The `ADVERSE_MEDIA` result.
     *
     * @param RiskCheckAdverseMediaReport $adverseMedia
     *
     * @return self
     */
    public function setAdverseMedia(RiskCheckAdverseMediaReport $adverseMedia): self
    {
        $this->initialized['adverseMedia'] = true;
        $this->adverseMedia = $adverseMedia;
        return $this;
    }
}