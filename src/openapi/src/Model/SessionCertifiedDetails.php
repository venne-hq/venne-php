<?php

namespace Venne\OpenAPI\Model;

class SessionCertifiedDetails
{
    /**
     * The scheme, such as `"RIGHT_TO_WORK"`.
     *
     * @var string
     */
    public string $checkType;
    /**
     * @var bool
     */
    public bool $identityVerified;
    /**
     * In `YYYY-MM-DD` format. `null` unless `identity_verified` is `true`.
     *
     * @var string|null
     */
    public ?string $dateOfIdentityCheck;
    /**
     * `null` except on DBS flows.
     *
     * @var bool|null
     */
    public ?bool $addressVerified;
    /**
     * In `YYYY-MM-DD` format. `null` unless `address_verified` is `true`.
     *
     * @var string|null
     */
    public ?string $dateOfAddressCheck;
    /**
     * @var string
     */
    public string $evidenceCheckedBy;
    /**
     * @var string
     */
    public string $trustFrameworkVersion;
    /**
     * @var bool
     */
    public bool $supplementaryCodeCompliant;
    /**
     * @var string
     */
    public string $registrationEntry;
}