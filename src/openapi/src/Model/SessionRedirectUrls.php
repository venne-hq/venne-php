<?php

namespace Venne\OpenAPI\Model;

class SessionRedirectUrls
{
    /**
     * Where to send the person when they're verified.
     *
     * @var string
     */
    public string $verified;
    /**
     * Where to send the person when they finish but the result isn't final yet.
     *
     * @var string
     */
    public string $pending;
    /**
     * Where to send the person when verification fails.
     *
     * @var string
     */
    public string $failed;
}