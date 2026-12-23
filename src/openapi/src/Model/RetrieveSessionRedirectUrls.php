<?php

namespace Venne\OpenAPI\Model;

class RetrieveSessionRedirectUrls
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
     * @var string|null
     */
    protected $verified;
    /**
     * @var string|null
     */
    protected $pending;
    /**
     * @var string|null
     */
    protected $failed;
    /**
     * @return string|null
     */
    public function getVerified(): ?string
    {
        return $this->verified;
    }
    /**
     * @param string|null $verified
     *
     * @return self
     */
    public function setVerified(?string $verified): self
    {
        $this->initialized['verified'] = true;
        $this->verified = $verified;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getPending(): ?string
    {
        return $this->pending;
    }
    /**
     * @param string|null $pending
     *
     * @return self
     */
    public function setPending(?string $pending): self
    {
        $this->initialized['pending'] = true;
        $this->pending = $pending;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getFailed(): ?string
    {
        return $this->failed;
    }
    /**
     * @param string|null $failed
     *
     * @return self
     */
    public function setFailed(?string $failed): self
    {
        $this->initialized['failed'] = true;
        $this->failed = $failed;
        return $this;
    }
}