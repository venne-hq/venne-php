<?php

namespace Venne\OpenAPI\Model;

class RetrieveSessionRedirectUrls
{
    /**
     * @var string|null
     */
    public ?string $verified;
    /**
     * @var string|null
     */
    public ?string $pending;
    /**
     * @var string|null
     */
    public ?string $failed;
}