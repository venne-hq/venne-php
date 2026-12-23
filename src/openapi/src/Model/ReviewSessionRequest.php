<?php

namespace Venne\OpenAPI\Model;

class ReviewSessionRequest
{
    /**
     * | Value | Meaning |
     * |---|---|
     * | `APPROVED` | Your team approved the session. |
     * | `REJECTED` | Your team rejected the session. |
     *
     * @var string
     */
    public string $outcome;
}