<?php

namespace Venne\OpenAPI\Model;

class ShareSessionRequest
{
    /**
     * How long the link works, in seconds, from 1 to 600.
     *
     * @var float
     */
    public float $expiresIn = 180.0;
}