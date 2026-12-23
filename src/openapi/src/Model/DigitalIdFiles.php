<?php

namespace Venne\OpenAPI\Model;

class DigitalIdFiles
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
    protected $document;
    /**
     * @var string|null
     */
    protected $photo;
    /**
     * @return string|null
     */
    public function getDocument(): ?string
    {
        return $this->document;
    }
    /**
     * @param string|null $document
     *
     * @return self
     */
    public function setDocument(?string $document): self
    {
        $this->initialized['document'] = true;
        $this->document = $document;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getPhoto(): ?string
    {
        return $this->photo;
    }
    /**
     * @param string|null $photo
     *
     * @return self
     */
    public function setPhoto(?string $photo): self
    {
        $this->initialized['photo'] = true;
        $this->photo = $photo;
        return $this;
    }
}