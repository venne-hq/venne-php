<?php

namespace Venne\OpenAPI\Model;

class PostcodeResponse
{
    /**
     * The postcode, as Royal Mail writes it.
     *
     * @var string
     */
    public string $postcode;
    /**
     * Every address at the postcode. Each can be sent unchanged as `address`.
     *
     * @var list<PostcodeAddress>
     */
    public array $addresses;
}