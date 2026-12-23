<?php

namespace Venne\OpenAPI\Model;

class AccountResponse
{
    /**
     * The ID of the account, prefixed with `acc_`.
     *
     * @var string
     */
    public string $id;
    /**
     * Your own reference for this account. `null` when it has none.
     *
     * @var string|null
     */
    public ?string $referenceId;
    /**
     * The person's first name, or given names. `null` when the account has none.
     *
     * @var string|null
     */
    public ?string $firstName;
    /**
     * The person's last name. `null` when the account has none.
     *
     * @var string|null
     */
    public ?string $lastName;
    /**
     * The person's date of birth, in `YYYY-MM-DD` format. `null` when the account has none.
     *
     * @var string|null
     */
    public ?string $dateOfBirth;
    /**
     * The person's email address, in lower case. `null` when the account has none.
     *
     * @var string|null
     */
    public ?string $email;
    /**
     * The person's phone number, in E.164 format. `null` when the account has none.
     *
     * @var string|null
     */
    public ?string $phone;
    /**
     * The person's address. `null` when the account has none.
     *
     * @var PublicAddress|null
     */
    public ?PublicAddress $address;
    /**
     * The ID of the artefact holding the person's face, prefixed with `art_`. Either a `FACE_SCAN` you uploaded or the `LIVENESS_SCAN` from their verification. `null` when the account has none.
     *
     * @var string|null
     */
    public ?string $faceScanId;
    /**
     * Whether an account is monitored, and since when.
     *
     * @var AccountMonitoring
     */
    public AccountMonitoring $monitoring;
    /**
     * Time at which the account was created, in ISO 8601.
     *
     * @var string
     */
    public string $createdAt;
    /**
     * Time at which the account was last updated, in ISO 8601.
     *
     * @var string
     */
    public string $updatedAt;
    /**
     * Time at which the account was blocked, in ISO 8601. `null` when it isn't blocked.
     *
     * @var string|null
     */
    public ?string $blockedAt;
    /**
     * Why the account is blocked. `null` when it isn't blocked.
     *
     * @var AccountBlockDetails|null
     */
    public ?AccountBlockDetails $blockDetails;
    /**
     * Time at which the account was closed, in ISO 8601. `null` when the account isn't closed.
     *
     * @var string|null
     */
    public ?string $closedAt;
    /**
     * Only on an erased object, always `true`.
     *
     * @var bool
     */
    public bool $deleted;
}