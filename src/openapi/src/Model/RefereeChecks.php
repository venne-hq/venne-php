<?php

namespace Venne\OpenAPI\Model;

class RefereeChecks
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
     * One check's result.
     *
     * @var SessionCheck
     */
    protected $professionalEmailAccepted;
    /**
     * One check's result.
     *
     * @return SessionCheck
     */
    public function getProfessionalEmailAccepted(): SessionCheck
    {
        return $this->professionalEmailAccepted;
    }
    /**
     * One check's result.
     *
     * @param SessionCheck $professionalEmailAccepted
     *
     * @return self
     */
    public function setProfessionalEmailAccepted(SessionCheck $professionalEmailAccepted): self
    {
        $this->initialized['professionalEmailAccepted'] = true;
        $this->professionalEmailAccepted = $professionalEmailAccepted;
        return $this;
    }
}