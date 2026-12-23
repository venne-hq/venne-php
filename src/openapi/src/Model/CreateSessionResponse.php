<?php

namespace Venne\OpenAPI\Model;

class CreateSessionResponse
{
    /**
     * The ID of the verification session, prefixed with `vs_`.
     *
     * @var string
     */
    public string $id;
    /**
     * The ID of the flow the person will follow.
     *
     * @var string
     */
    public string $flowId;
    /**
     * The ID of the session's account, prefixed with `acc_`. See [Create a verification session](/api/v2/create-verification-session).
     *
     * @var string
     */
    public string $accountId;
    /**
     * Your own reference for this session, such as a user ID, to match it with your records.
     *
     * @var string|null
     */
    public ?string $referenceId;
    /**
     * The hosted page where the person completes the flow. Send them to it.
     *
     * @var string
     */
    public string $url;
    /**
     * Time at which the session was created, in ISO 8601.
     *
     * @var string
     */
    public string $createdAt;
    /**
     * Time at which the session expires, in ISO 8601.
     *
     * @var string
     */
    public string $expiresAt;
}