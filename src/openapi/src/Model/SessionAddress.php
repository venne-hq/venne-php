<?php

namespace Venne\OpenAPI\Model;

class SessionAddress
{
    /**
     * The house or building number, with any flat or unit number in front.
     *
     * @var string|null
     */
    public ?string $residenceNumber;
    /**
     * The building's name.
     *
     * @var string|null
     */
    public ?string $buildingName;
    /**
     * The street name.
     *
     * @var string|null
     */
    public ?string $street;
    /**
     * The town or city.
     *
     * @var string|null
     */
    public ?string $city;
    /**
     * The postcode.
     *
     * @var string|null
     */
    public ?string $postcode;
    /**
     * The county, state or province.
     *
     * @var string|null
     */
    public ?string $region;
    /**
     * The two-letter country code (ISO 3166-1 alpha-2).
     *
     * @var string|null
     */
    public ?string $countryCode;
    /**
     * The address as one line, on an older session. See [Addresses](/addresses#verification-sessions).
     *
     * @var string|null
     */
    public ?string $line1;
}