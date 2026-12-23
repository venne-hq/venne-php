<?php

namespace Venne\OpenAPI\Model;

class CreateSessionRequest
{
    /**
     * The ID of the flow the person will follow.
     *
     * @var string
     */
    public string $flowId;
    /**
     * The ID of the account, prefixed with `acc_`. Send it instead of the person's details. A closed account can't start a session.
     *
     * @var string
     */
    public string $accountId;
    /**
     * Your own reference for this session, such as a user ID, to match it with your records. Up to 255 characters.
     *
     * @var string
     */
    public string $referenceId;
    /**
     * The person's first name, or given names. Up to 100 characters.
     *
     * @var string
     */
    public string $firstName;
    /**
     * The person's last name. Up to 100 characters.
     *
     * @var string
     */
    public string $lastName;
    /**
     * The person's date of birth, in `YYYY-MM-DD` format.
     *
     * @var string
     */
    public string $dateOfBirth;
    /**
     * The person's email address. Required unless you send `account_id`.
     *
     * @var string
     */
    public string $email;
    /**
     * The person's phone number, in E.164 format. Up to 32 characters. Needs `account_id`. It's used for this session only, and the account isn't changed.
     *
     * @var string
     */
    public string $phone;
    /**
     * An address, as separate fields. Each is up to 200 characters. See [Addresses](/addresses).
     *
     * @var AddressParams
     */
    public AddressParams $address;
    /**
     * The ID of an artefact [uploaded](/api/v2/upload-artefact) with `purpose` `FACE_SCAN`, prefixed with `art_`. Compared with the photo on the person's document. Needs `account_id`. It's used for this session only, and the account isn't changed.
     *
     * @var string
     */
    public string $faceScanId;
    /**
     * @var SessionRedirectUrls
     */
    public SessionRedirectUrls $redirectUrls;
    /**
     * Your team's display name on the verification. Needs custom branding on your plan. Up to 100 characters.
     *
     * @var string
     */
    public string $teamName;
    /**
     * The ID of an artefact [uploaded](/api/v2/upload-artefact) with `purpose` `LOGO`, prefixed with `art_`. Shown on the verification. Needs custom branding on your plan.
     *
     * @var string
     */
    public string $logoId;
    /**
     * Time at which the session expires, in ISO 8601. Must be in the future. Defaults to the flow's expiry.
     *
     * @var string
     */
    public string $expiresAt;
}