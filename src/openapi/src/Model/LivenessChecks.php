<?php

namespace Venne\OpenAPI\Model;

class LivenessChecks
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
    protected $livePerson;
    /**
     * One check's result.
     *
     * @var SessionCheck
     */
    protected $faceMatch;
    /**
     * One check's result.
     *
     * @var SessionCheck
     */
    protected $notThePerson;
    /**
     * One check's result.
     *
     * @return SessionCheck
     */
    public function getLivePerson(): SessionCheck
    {
        return $this->livePerson;
    }
    /**
     * One check's result.
     *
     * @param SessionCheck $livePerson
     *
     * @return self
     */
    public function setLivePerson(SessionCheck $livePerson): self
    {
        $this->initialized['livePerson'] = true;
        $this->livePerson = $livePerson;
        return $this;
    }
    /**
     * One check's result.
     *
     * @return SessionCheck
     */
    public function getFaceMatch(): SessionCheck
    {
        return $this->faceMatch;
    }
    /**
     * One check's result.
     *
     * @param SessionCheck $faceMatch
     *
     * @return self
     */
    public function setFaceMatch(SessionCheck $faceMatch): self
    {
        $this->initialized['faceMatch'] = true;
        $this->faceMatch = $faceMatch;
        return $this;
    }
    /**
     * One check's result.
     *
     * @return SessionCheck
     */
    public function getNotThePerson(): SessionCheck
    {
        return $this->notThePerson;
    }
    /**
     * One check's result.
     *
     * @param SessionCheck $notThePerson
     *
     * @return self
     */
    public function setNotThePerson(SessionCheck $notThePerson): self
    {
        $this->initialized['notThePerson'] = true;
        $this->notThePerson = $notThePerson;
        return $this;
    }
}