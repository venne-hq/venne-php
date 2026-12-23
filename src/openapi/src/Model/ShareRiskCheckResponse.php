<?php

namespace Venne\OpenAPI\Model;

class ShareRiskCheckResponse
{
    /**
     * The link to the risk check's results page. Anyone with it can open the page until `expires_at`.
     *
     * @var string
     */
    public string $url;
    /**
     * How long the link works, in seconds.
     *
     * @var float
     */
    public float $expiresIn;
    /**
     * Time at which the link stops working, in ISO 8601.
     *
     * @var string
     */
    public string $expiresAt;
}