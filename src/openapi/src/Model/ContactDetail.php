<?php

namespace Venne\OpenAPI\Model;

class ContactDetail
{
    /**
     * @var string
     */
    public string $state;
    /**
     * When the person entered the code we sent, in ISO 8601. `null` until they do.
     *
     * @var string|null
     */
    public ?string $verifiedAt;
}