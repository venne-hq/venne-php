<?php

namespace Venne\OpenAPI\Model;

class AuthenticateRequest
{
    /**
     * Your client ID, from API integration in the dashboard.
     *
     * @var string
     */
    public string $clientId;
    /**
     * Your secret key. A sandbox key creates a sandbox token, and a live key a live one.
     *
     * @var string
     */
    public string $clientSecret;
}