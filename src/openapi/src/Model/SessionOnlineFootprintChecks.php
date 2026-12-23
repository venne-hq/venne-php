<?php

namespace Venne\OpenAPI\Model;

class SessionOnlineFootprintChecks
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
     * One online footprint score.
     *
     * @var SessionOnlineFootprintCheck
     */
    protected $emailScore;
    /**
     * One online footprint score.
     *
     * @var SessionOnlineFootprintCheck
     */
    protected $phoneScore;
    /**
     * One online footprint score.
     *
     * @return SessionOnlineFootprintCheck
     */
    public function getEmailScore(): SessionOnlineFootprintCheck
    {
        return $this->emailScore;
    }
    /**
     * One online footprint score.
     *
     * @param SessionOnlineFootprintCheck $emailScore
     *
     * @return self
     */
    public function setEmailScore(SessionOnlineFootprintCheck $emailScore): self
    {
        $this->initialized['emailScore'] = true;
        $this->emailScore = $emailScore;
        return $this;
    }
    /**
     * One online footprint score.
     *
     * @return SessionOnlineFootprintCheck
     */
    public function getPhoneScore(): SessionOnlineFootprintCheck
    {
        return $this->phoneScore;
    }
    /**
     * One online footprint score.
     *
     * @param SessionOnlineFootprintCheck $phoneScore
     *
     * @return self
     */
    public function setPhoneScore(SessionOnlineFootprintCheck $phoneScore): self
    {
        $this->initialized['phoneScore'] = true;
        $this->phoneScore = $phoneScore;
        return $this;
    }
}