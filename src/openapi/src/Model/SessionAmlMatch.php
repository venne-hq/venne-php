<?php

namespace Venne\OpenAPI\Model;

class SessionAmlMatch
{
    /**
     * @var string
     */
    public string $id;
    /**
     * @var string
     */
    public string $caption;
    /**
     * @var float
     */
    public float $score;
    /**
     * The lists the entry is on.
     *
     * @var list<SessionAmlDataset>
     */
    public array $datasets;
}