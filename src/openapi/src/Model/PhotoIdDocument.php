<?php

namespace Venne\OpenAPI\Model;

class PhotoIdDocument
{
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
     * @var string|null
     */
    public ?string $number;
    /**
     * @var string|null
     */
    public ?string $expirationDate;
    /**
     * @var string|null
     */
    public ?string $issuingCountry;
    /**
     * @var string|null
     */
    public ?string $mrzCode;
    /**
     * @var string|null
     */
    public ?string $icaoFormat;
    /**
     * @var string|null
     */
    public ?string $smartCardNumber;
}