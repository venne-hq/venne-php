<?php

namespace Venne\OpenAPI\Model;

class RiskCheckOfficialRecordsChecks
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
     * The result of one official records check.
     *
     * @var OfficialRecordsCheckResult
     */
    protected $iDENTITYMATCH;
    /**
     * The result of one official records check.
     *
     * @var OfficialRecordsCheckResult
     */
    protected $rESIDENCYMATCH;
    /**
     * The result of one official records check.
     *
     * @return OfficialRecordsCheckResult
     */
    public function getIDENTITYMATCH(): OfficialRecordsCheckResult
    {
        return $this->iDENTITYMATCH;
    }
    /**
     * The result of one official records check.
     *
     * @param OfficialRecordsCheckResult $iDENTITYMATCH
     *
     * @return self
     */
    public function setIDENTITYMATCH(OfficialRecordsCheckResult $iDENTITYMATCH): self
    {
        $this->initialized['iDENTITYMATCH'] = true;
        $this->iDENTITYMATCH = $iDENTITYMATCH;
        return $this;
    }
    /**
     * The result of one official records check.
     *
     * @return OfficialRecordsCheckResult
     */
    public function getRESIDENCYMATCH(): OfficialRecordsCheckResult
    {
        return $this->rESIDENCYMATCH;
    }
    /**
     * The result of one official records check.
     *
     * @param OfficialRecordsCheckResult $rESIDENCYMATCH
     *
     * @return self
     */
    public function setRESIDENCYMATCH(OfficialRecordsCheckResult $rESIDENCYMATCH): self
    {
        $this->initialized['rESIDENCYMATCH'] = true;
        $this->rESIDENCYMATCH = $rESIDENCYMATCH;
        return $this;
    }
}