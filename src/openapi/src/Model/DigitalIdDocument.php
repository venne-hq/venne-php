<?php

namespace Venne\OpenAPI\Model;

class DigitalIdDocument
{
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
    public string $type;
    /**
     * @var string|null
     */
    public ?string $firstName;
    /**
     * @var string|null
     */
    public ?string $lastName;
    /**
     * @var string|null
     */
    public ?string $dateOfBirth;
    /**
     * @var SessionAddress|null
     */
    public ?SessionAddress $address;
    /**
     * An ISO 3166-1 alpha-2 country code.
     *
     * @var string|null
     */
    public ?string $nationality;
    /**
     * @var string|null
     */
    public ?string $number;
    /**
     * @var string|null
     */
    public ?string $referenceNumber;
    /**
     * @var string|null
     */
    public ?string $immigrationStatus;
    /**
     * @var string|null
     */
    public ?string $validFrom;
    /**
     * @var string|null
     */
    public ?string $expirationDate;
    /**
     * @var EvisaWorkConditions|null
     */
    public ?EvisaWorkConditions $workConditions;
}