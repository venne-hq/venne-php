<?php

namespace Venne\OpenAPI\Model;

use Venne\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Venne\OpenAPI\Runtime\AdditionalPropertiesInterface;
class ContactStepPhone implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var array
     */
    protected $initialized = [];
    public function isInitialized($property): bool
    {
        return array_key_exists($property, $this->initialized);
    }
    /**
     * @var string
     */
    protected $state;
    /**
     * When the person entered the code we sent, in ISO 8601. `null` until they do.
     *
     * @var string|null
     */
    protected $verifiedAt;
    /**
     * @return string
     */
    public function getState(): string
    {
        return $this->state;
    }
    /**
     * @param string $state
     *
     * @return self
     */
    public function setState(string $state): self
    {
        $this->initialized['state'] = true;
        $this->state = $state;
        return $this;
    }
    /**
     * When the person entered the code we sent, in ISO 8601. `null` until they do.
     *
     * @return string|null
     */
    public function getVerifiedAt(): ?string
    {
        return $this->verifiedAt;
    }
    /**
     * When the person entered the code we sent, in ISO 8601. `null` until they do.
     *
     * @param string|null $verifiedAt
     *
     * @return self
     */
    public function setVerifiedAt(?string $verifiedAt): self
    {
        $this->initialized['verifiedAt'] = true;
        $this->verifiedAt = $verifiedAt;
        return $this;
    }
    public function definedProperties(): array
    {
        return ['state' => ['state', 'getState', 'setState'], 'verifiedAt' => ['verified_at', 'getVerifiedAt', 'setVerifiedAt']];
    }
}