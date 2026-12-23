<?php

namespace Venne\OpenAPI\Model;

class PhotoIdDocument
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
     * | Value | Meaning |
     * |---|---|
     * | `PASSPORT` | A passport. |
     * | `DRIVING_LICENCE` | A driving licence. |
     * | `ID_CARD` | An ID card. |
     * | `NATIONAL_ID` | A national ID card, on a session from before these were read as `ID_CARD`. |
     * | `CITIZEN_CARD` | A CitizenCard, on a session from before these were read as `ID_CARD`. |
     * | `YOUNG_SCOT` | A Young Scot card, on a session from before these were read as `ID_CARD`. |
     * | `NATIONAL_ENTITLEMENT_CARD` | A National Entitlement Card, on a session from before these were read as `ID_CARD`. |
     * | `UNFAMILIAR_PHOTO_ID` | A photo ID that wasn't recognised. |
     *
     * @var string
     */
    protected $type;
    /**
     * @var string|null
     */
    protected $firstName;
    /**
     * @var string|null
     */
    protected $lastName;
    /**
     * @var string|null
     */
    protected $dateOfBirth;
    /**
     * @var string|null
     */
    protected $number;
    /**
     * @var string|null
     */
    protected $expirationDate;
    /**
     * @var string|null
     */
    protected $issuingCountry;
    /**
     * @var string|null
     */
    protected $mrzCode;
    /**
     * @var string|null
     */
    protected $icaoFormat;
    /**
     * @var string|null
     */
    protected $smartCardNumber;
    /**
     * | Value | Meaning |
     * |---|---|
     * | `PASSPORT` | A passport. |
     * | `DRIVING_LICENCE` | A driving licence. |
     * | `ID_CARD` | An ID card. |
     * | `NATIONAL_ID` | A national ID card, on a session from before these were read as `ID_CARD`. |
     * | `CITIZEN_CARD` | A CitizenCard, on a session from before these were read as `ID_CARD`. |
     * | `YOUNG_SCOT` | A Young Scot card, on a session from before these were read as `ID_CARD`. |
     * | `NATIONAL_ENTITLEMENT_CARD` | A National Entitlement Card, on a session from before these were read as `ID_CARD`. |
     * | `UNFAMILIAR_PHOTO_ID` | A photo ID that wasn't recognised. |
     *
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }
    /**
    * | Value | Meaning |
    |---|---|
    | `PASSPORT` | A passport. |
    | `DRIVING_LICENCE` | A driving licence. |
    | `ID_CARD` | An ID card. |
    | `NATIONAL_ID` | A national ID card, on a session from before these were read as `ID_CARD`. |
    | `CITIZEN_CARD` | A CitizenCard, on a session from before these were read as `ID_CARD`. |
    | `YOUNG_SCOT` | A Young Scot card, on a session from before these were read as `ID_CARD`. |
    | `NATIONAL_ENTITLEMENT_CARD` | A National Entitlement Card, on a session from before these were read as `ID_CARD`. |
    | `UNFAMILIAR_PHOTO_ID` | A photo ID that wasn't recognised. |
    *
    * @param string $type
    *
    * @return self
    */
    public function setType(string $type): self
    {
        $this->initialized['type'] = true;
        $this->type = $type;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getFirstName(): ?string
    {
        return $this->firstName;
    }
    /**
     * @param string|null $firstName
     *
     * @return self
     */
    public function setFirstName(?string $firstName): self
    {
        $this->initialized['firstName'] = true;
        $this->firstName = $firstName;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getLastName(): ?string
    {
        return $this->lastName;
    }
    /**
     * @param string|null $lastName
     *
     * @return self
     */
    public function setLastName(?string $lastName): self
    {
        $this->initialized['lastName'] = true;
        $this->lastName = $lastName;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getDateOfBirth(): ?string
    {
        return $this->dateOfBirth;
    }
    /**
     * @param string|null $dateOfBirth
     *
     * @return self
     */
    public function setDateOfBirth(?string $dateOfBirth): self
    {
        $this->initialized['dateOfBirth'] = true;
        $this->dateOfBirth = $dateOfBirth;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getNumber(): ?string
    {
        return $this->number;
    }
    /**
     * @param string|null $number
     *
     * @return self
     */
    public function setNumber(?string $number): self
    {
        $this->initialized['number'] = true;
        $this->number = $number;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getExpirationDate(): ?string
    {
        return $this->expirationDate;
    }
    /**
     * @param string|null $expirationDate
     *
     * @return self
     */
    public function setExpirationDate(?string $expirationDate): self
    {
        $this->initialized['expirationDate'] = true;
        $this->expirationDate = $expirationDate;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getIssuingCountry(): ?string
    {
        return $this->issuingCountry;
    }
    /**
     * @param string|null $issuingCountry
     *
     * @return self
     */
    public function setIssuingCountry(?string $issuingCountry): self
    {
        $this->initialized['issuingCountry'] = true;
        $this->issuingCountry = $issuingCountry;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getMrzCode(): ?string
    {
        return $this->mrzCode;
    }
    /**
     * @param string|null $mrzCode
     *
     * @return self
     */
    public function setMrzCode(?string $mrzCode): self
    {
        $this->initialized['mrzCode'] = true;
        $this->mrzCode = $mrzCode;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getIcaoFormat(): ?string
    {
        return $this->icaoFormat;
    }
    /**
     * @param string|null $icaoFormat
     *
     * @return self
     */
    public function setIcaoFormat(?string $icaoFormat): self
    {
        $this->initialized['icaoFormat'] = true;
        $this->icaoFormat = $icaoFormat;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getSmartCardNumber(): ?string
    {
        return $this->smartCardNumber;
    }
    /**
     * @param string|null $smartCardNumber
     *
     * @return self
     */
    public function setSmartCardNumber(?string $smartCardNumber): self
    {
        $this->initialized['smartCardNumber'] = true;
        $this->smartCardNumber = $smartCardNumber;
        return $this;
    }
}