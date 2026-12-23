<?php

namespace Venne\OpenAPI\Model;

class UpdateAccountRequest
{
    /**
     * Your own reference for this account. Up to 255 characters. `null` removes it.
     *
     * @var string|null
     */
    public ?string $referenceId;
    /**
     * The person's first name, or given names. Up to 100 characters. Can't be removed.
     *
     * @var string
     */
    public string $firstName;
    /**
     * The person's last name. Up to 100 characters. Can't be removed.
     *
     * @var string
     */
    public string $lastName;
    /**
     * The person's date of birth, in `YYYY-MM-DD` format. Can't be in the future. Can't be removed.
     *
     * @var string
     */
    public string $dateOfBirth;
    /**
     * The person's email address. Up to 254 characters. `null` removes it.
     *
     * @var string|null
     */
    public ?string $email;
    /**
     * The person's phone number, in E.164 format. A number without a country code is read as a UK number. Up to 32 characters. `null` removes it.
     *
     * @var string|null
     */
    public ?string $phone;
    /**
     * The person's address. Replaces the whole address. `null` removes it. An address from [Retrieve a postcode](/api/v2/get-postcode) can be sent unchanged. See [Addresses](/addresses).
     *
     * @var AddressParams|null
     */
    public ?AddressParams $address;
    /**
     * The ID of an artefact [uploaded](/api/v2/upload-artefact) with `purpose` `FACE_SCAN`, prefixed with `art_`. Replaces the account's face scan. `null` removes it.
     *
     * @var string|null
     */
    public ?string $faceScanId;
}