<?php

namespace Venne\OpenAPI\Model;

class DigitalIdDocument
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
     * | `UK_RIGHT_TO_WORK` | A UK eVisa, checked for the right to work. |
     * | `UK_RIGHT_TO_RENT` | A UK eVisa, checked for the right to rent. |
     * | `UK_IMMIGRATION_STATUS` | A UK eVisa, checked for immigration status. |
     * | `SWEDEN_BANK_ID` | A Swedish BankID. |
     * | `ONE_ID` | A OneID. |
     * | `YOTI` | A Yoti digital ID. |
     * | `SMART_ID` | A Smart-ID. |
     * | `NIGERIA_NIN_LOOKUP` | A Nigerian National Identification Number, looked up in the national register. |
     * | `MEXICO_CURP_LOOKUP` | A Mexican CURP, looked up in the national register. |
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
     * @var DigitalIdDocumentAddress|null
     */
    protected $address;
    /**
     * An ISO 3166-1 alpha-2 country code.
     *
     * @var string|null
     */
    protected $nationality;
    /**
     * @var string|null
     */
    protected $number;
    /**
     * @var string|null
     */
    protected $referenceNumber;
    /**
     * @var string|null
     */
    protected $immigrationStatus;
    /**
     * @var string|null
     */
    protected $validFrom;
    /**
     * @var string|null
     */
    protected $expirationDate;
    /**
     * @var DigitalIdDocumentWorkConditions|null
     */
    protected $workConditions;
    /**
     * | Value | Meaning |
     * |---|---|
     * | `UK_RIGHT_TO_WORK` | A UK eVisa, checked for the right to work. |
     * | `UK_RIGHT_TO_RENT` | A UK eVisa, checked for the right to rent. |
     * | `UK_IMMIGRATION_STATUS` | A UK eVisa, checked for immigration status. |
     * | `SWEDEN_BANK_ID` | A Swedish BankID. |
     * | `ONE_ID` | A OneID. |
     * | `YOTI` | A Yoti digital ID. |
     * | `SMART_ID` | A Smart-ID. |
     * | `NIGERIA_NIN_LOOKUP` | A Nigerian National Identification Number, looked up in the national register. |
     * | `MEXICO_CURP_LOOKUP` | A Mexican CURP, looked up in the national register. |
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
    | `UK_RIGHT_TO_WORK` | A UK eVisa, checked for the right to work. |
    | `UK_RIGHT_TO_RENT` | A UK eVisa, checked for the right to rent. |
    | `UK_IMMIGRATION_STATUS` | A UK eVisa, checked for immigration status. |
    | `SWEDEN_BANK_ID` | A Swedish BankID. |
    | `ONE_ID` | A OneID. |
    | `YOTI` | A Yoti digital ID. |
    | `SMART_ID` | A Smart-ID. |
    | `NIGERIA_NIN_LOOKUP` | A Nigerian National Identification Number, looked up in the national register. |
    | `MEXICO_CURP_LOOKUP` | A Mexican CURP, looked up in the national register. |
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
     * @return DigitalIdDocumentAddress|null
     */
    public function getAddress(): ?DigitalIdDocumentAddress
    {
        return $this->address;
    }
    /**
     * @param DigitalIdDocumentAddress|null $address
     *
     * @return self
     */
    public function setAddress(?DigitalIdDocumentAddress $address): self
    {
        $this->initialized['address'] = true;
        $this->address = $address;
        return $this;
    }
    /**
     * An ISO 3166-1 alpha-2 country code.
     *
     * @return string|null
     */
    public function getNationality(): ?string
    {
        return $this->nationality;
    }
    /**
     * An ISO 3166-1 alpha-2 country code.
     *
     * @param string|null $nationality
     *
     * @return self
     */
    public function setNationality(?string $nationality): self
    {
        $this->initialized['nationality'] = true;
        $this->nationality = $nationality;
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
    public function getReferenceNumber(): ?string
    {
        return $this->referenceNumber;
    }
    /**
     * @param string|null $referenceNumber
     *
     * @return self
     */
    public function setReferenceNumber(?string $referenceNumber): self
    {
        $this->initialized['referenceNumber'] = true;
        $this->referenceNumber = $referenceNumber;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getImmigrationStatus(): ?string
    {
        return $this->immigrationStatus;
    }
    /**
     * @param string|null $immigrationStatus
     *
     * @return self
     */
    public function setImmigrationStatus(?string $immigrationStatus): self
    {
        $this->initialized['immigrationStatus'] = true;
        $this->immigrationStatus = $immigrationStatus;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getValidFrom(): ?string
    {
        return $this->validFrom;
    }
    /**
     * @param string|null $validFrom
     *
     * @return self
     */
    public function setValidFrom(?string $validFrom): self
    {
        $this->initialized['validFrom'] = true;
        $this->validFrom = $validFrom;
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
     * @return DigitalIdDocumentWorkConditions|null
     */
    public function getWorkConditions(): ?DigitalIdDocumentWorkConditions
    {
        return $this->workConditions;
    }
    /**
     * @param DigitalIdDocumentWorkConditions|null $workConditions
     *
     * @return self
     */
    public function setWorkConditions(?DigitalIdDocumentWorkConditions $workConditions): self
    {
        $this->initialized['workConditions'] = true;
        $this->workConditions = $workConditions;
        return $this;
    }
}