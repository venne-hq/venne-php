<?php

namespace Venne\OpenAPI\Model;

class SessionRedirectUrls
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
     * Where to send the person when they're verified.
     *
     * @var string
     */
    protected $verified;
    /**
     * Where to send the person when they finish but the result isn't final yet.
     *
     * @var string
     */
    protected $pending;
    /**
     * Where to send the person when verification fails.
     *
     * @var string
     */
    protected $failed;
    /**
     * Where to send the person when they're verified.
     *
     * @return string
     */
    public function getVerified(): string
    {
        return $this->verified;
    }
    /**
     * Where to send the person when they're verified.
     *
     * @param string $verified
     *
     * @return self
     */
    public function setVerified(string $verified): self
    {
        $this->initialized['verified'] = true;
        $this->verified = $verified;
        return $this;
    }
    /**
     * Where to send the person when they finish but the result isn't final yet.
     *
     * @return string
     */
    public function getPending(): string
    {
        return $this->pending;
    }
    /**
     * Where to send the person when they finish but the result isn't final yet.
     *
     * @param string $pending
     *
     * @return self
     */
    public function setPending(string $pending): self
    {
        $this->initialized['pending'] = true;
        $this->pending = $pending;
        return $this;
    }
    /**
     * Where to send the person when verification fails.
     *
     * @return string
     */
    public function getFailed(): string
    {
        return $this->failed;
    }
    /**
     * Where to send the person when verification fails.
     *
     * @param string $failed
     *
     * @return self
     */
    public function setFailed(string $failed): self
    {
        $this->initialized['failed'] = true;
        $this->failed = $failed;
        return $this;
    }
}