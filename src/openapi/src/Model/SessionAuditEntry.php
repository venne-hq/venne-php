<?php

namespace Venne\OpenAPI\Model;

class SessionAuditEntry
{
    /**
     * | Value | Meaning |
     * |---|---|
     * | `SESSION_CREATED` | The session was created. |
     * | `SESSION_SUBMITTED` | The person finished their steps. |
     * | `SESSION_DECIDED` | The session got its result. |
     * | `SESSION_REVIEWED` | Your team reviewed the session. |
     *
     * @var string
     */
    public string $event;
    /**
     * Time at which it happened, in ISO 8601.
     *
     * @var string
     */
    public string $timestamp;
}