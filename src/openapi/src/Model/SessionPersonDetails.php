<?php

namespace Venne\OpenAPI\Model;

class SessionPersonDetails
{
    /**
     * @var string|null
     */
    public ?string $firstName;
    /**
     * @var string|null
     */
    public ?string $lastName;
    /**
     * In `YYYY-MM-DD` format.
     *
     * @var string|null
     */
    public ?string $dateOfBirth;
    /**
     * @var string|null
     */
    public ?string $email;
    /**
     * In E.164 format.
     *
     * @var string|null
     */
    public ?string $phone;
    /**
     * @var SessionAddress|null
     */
    public ?SessionAddress $address;
}