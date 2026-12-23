<?php

namespace Venne\OpenAPI\Model;

class PostcodeResponse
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
     * The postcode, as Royal Mail writes it.
     *
     * @var string
     */
    protected $postcode;
    /**
     * Every address at the postcode. Each can be sent unchanged as `address`.
     *
     * @var list<PostcodeAddress>
     */
    protected $addresses;
    /**
     * The postcode, as Royal Mail writes it.
     *
     * @return string
     */
    public function getPostcode(): string
    {
        return $this->postcode;
    }
    /**
     * The postcode, as Royal Mail writes it.
     *
     * @param string $postcode
     *
     * @return self
     */
    public function setPostcode(string $postcode): self
    {
        $this->initialized['postcode'] = true;
        $this->postcode = $postcode;
        return $this;
    }
    /**
     * Every address at the postcode. Each can be sent unchanged as `address`.
     *
     * @return list<PostcodeAddress>
     */
    public function getAddresses(): array
    {
        return $this->addresses;
    }
    /**
     * Every address at the postcode. Each can be sent unchanged as `address`.
     *
     * @param list<PostcodeAddress> $addresses
     *
     * @return self
     */
    public function setAddresses(array $addresses): self
    {
        $this->initialized['addresses'] = true;
        $this->addresses = $addresses;
        return $this;
    }
}