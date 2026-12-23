<?php

namespace Venne\OpenAPI\Model;

class DocumentFiles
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
    protected $front;
    /**
     * @var string|null
     */
    protected $back;
    /**
     * @return string|null
     */
    public function getFront(): ?string
    {
        return $this->front;
    }
    /**
     * @param string|null $front
     *
     * @return self
     */
    public function setFront(?string $front): self
    {
        $this->initialized['front'] = true;
        $this->front = $front;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getBack(): ?string
    {
        return $this->back;
    }
    /**
     * @param string|null $back
     *
     * @return self
     */
    public function setBack(?string $back): self
    {
        $this->initialized['back'] = true;
        $this->back = $back;
        return $this;
    }
}