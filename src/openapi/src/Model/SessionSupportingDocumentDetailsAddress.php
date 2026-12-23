<?php

namespace Venne\OpenAPI\Model;

use Venne\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Venne\OpenAPI\Runtime\AdditionalPropertiesInterface;
class SessionSupportingDocumentDetailsAddress implements AdditionalPropertiesInterface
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
     * The house or building number, with any flat or unit number in front.
     *
     * @var string|null
     */
    protected $residenceNumber;
    /**
     * The building's name.
     *
     * @var string|null
     */
    protected $buildingName;
    /**
     * The street name.
     *
     * @var string|null
     */
    protected $street;
    /**
     * The town or city.
     *
     * @var string|null
     */
    protected $city;
    /**
     * The postcode.
     *
     * @var string|null
     */
    protected $postcode;
    /**
     * The county, state or province.
     *
     * @var string|null
     */
    protected $region;
    /**
     * The two-letter country code (ISO 3166-1 alpha-2).
     *
     * @var string|null
     */
    protected $countryCode;
    /**
     * The address as one line, on an older session. See [Addresses](/addresses#verification-sessions).
     *
     * @var string|null
     */
    protected $line1;
    /**
     * The house or building number, with any flat or unit number in front.
     *
     * @return string|null
     */
    public function getResidenceNumber(): ?string
    {
        return $this->residenceNumber;
    }
    /**
     * The house or building number, with any flat or unit number in front.
     *
     * @param string|null $residenceNumber
     *
     * @return self
     */
    public function setResidenceNumber(?string $residenceNumber): self
    {
        $this->initialized['residenceNumber'] = true;
        $this->residenceNumber = $residenceNumber;
        return $this;
    }
    /**
     * The building's name.
     *
     * @return string|null
     */
    public function getBuildingName(): ?string
    {
        return $this->buildingName;
    }
    /**
     * The building's name.
     *
     * @param string|null $buildingName
     *
     * @return self
     */
    public function setBuildingName(?string $buildingName): self
    {
        $this->initialized['buildingName'] = true;
        $this->buildingName = $buildingName;
        return $this;
    }
    /**
     * The street name.
     *
     * @return string|null
     */
    public function getStreet(): ?string
    {
        return $this->street;
    }
    /**
     * The street name.
     *
     * @param string|null $street
     *
     * @return self
     */
    public function setStreet(?string $street): self
    {
        $this->initialized['street'] = true;
        $this->street = $street;
        return $this;
    }
    /**
     * The town or city.
     *
     * @return string|null
     */
    public function getCity(): ?string
    {
        return $this->city;
    }
    /**
     * The town or city.
     *
     * @param string|null $city
     *
     * @return self
     */
    public function setCity(?string $city): self
    {
        $this->initialized['city'] = true;
        $this->city = $city;
        return $this;
    }
    /**
     * The postcode.
     *
     * @return string|null
     */
    public function getPostcode(): ?string
    {
        return $this->postcode;
    }
    /**
     * The postcode.
     *
     * @param string|null $postcode
     *
     * @return self
     */
    public function setPostcode(?string $postcode): self
    {
        $this->initialized['postcode'] = true;
        $this->postcode = $postcode;
        return $this;
    }
    /**
     * The county, state or province.
     *
     * @return string|null
     */
    public function getRegion(): ?string
    {
        return $this->region;
    }
    /**
     * The county, state or province.
     *
     * @param string|null $region
     *
     * @return self
     */
    public function setRegion(?string $region): self
    {
        $this->initialized['region'] = true;
        $this->region = $region;
        return $this;
    }
    /**
     * The two-letter country code (ISO 3166-1 alpha-2).
     *
     * @return string|null
     */
    public function getCountryCode(): ?string
    {
        return $this->countryCode;
    }
    /**
     * The two-letter country code (ISO 3166-1 alpha-2).
     *
     * @param string|null $countryCode
     *
     * @return self
     */
    public function setCountryCode(?string $countryCode): self
    {
        $this->initialized['countryCode'] = true;
        $this->countryCode = $countryCode;
        return $this;
    }
    /**
     * The address as one line, on an older session. See [Addresses](/addresses#verification-sessions).
     *
     * @return string|null
     */
    public function getLine1(): ?string
    {
        return $this->line1;
    }
    /**
     * The address as one line, on an older session. See [Addresses](/addresses#verification-sessions).
     *
     * @param string|null $line1
     *
     * @return self
     */
    public function setLine1(?string $line1): self
    {
        $this->initialized['line1'] = true;
        $this->line1 = $line1;
        return $this;
    }
    public function definedProperties(): array
    {
        return ['residenceNumber' => ['residence_number', 'getResidenceNumber', 'setResidenceNumber'], 'buildingName' => ['building_name', 'getBuildingName', 'setBuildingName'], 'street' => ['street', 'getStreet', 'setStreet'], 'city' => ['city', 'getCity', 'setCity'], 'postcode' => ['postcode', 'getPostcode', 'setPostcode'], 'region' => ['region', 'getRegion', 'setRegion'], 'countryCode' => ['country_code', 'getCountryCode', 'setCountryCode'], 'line1' => ['line1', 'getLine1', 'setLine1']];
    }
}