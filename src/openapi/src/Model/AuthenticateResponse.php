<?php

namespace Venne\OpenAPI\Model;

class AuthenticateResponse
{
    /**
     * The access token. Send it in the `Authorization` header, as `Bearer <access_token>`.
     *
     * @var string
     */
    public string $accessToken;
    /**
     * Number of seconds until the token expires.
     *
     * @var int
     */
    public int $expiresIn;
    /**
     * Time at which the token expires, in ISO 8601.
     *
     * @var string
     */
    public string $expiresAt;
}