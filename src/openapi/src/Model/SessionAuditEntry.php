<?php

namespace Venne\OpenAPI\Model;

class SessionAuditEntry
{
    /**
     * @var array
     */
    protected $initialized = [];
    public function isInitialized($property): bool
    {
        return array_key_exists($property, $this->initialized);
    }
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
    protected $event;
    /**
     * Time at which it happened, in ISO 8601.
     *
     * @var string
     */
    protected $timestamp;
    /**
     * | Value | Meaning |
     * |---|---|
     * | `SESSION_CREATED` | The session was created. |
     * | `SESSION_SUBMITTED` | The person finished their steps. |
     * | `SESSION_DECIDED` | The session got its result. |
     * | `SESSION_REVIEWED` | Your team reviewed the session. |
     *
     * @return string
     */
    public function getEvent(): string
    {
        return $this->event;
    }
    /**
    * | Value | Meaning |
    |---|---|
    | `SESSION_CREATED` | The session was created. |
    | `SESSION_SUBMITTED` | The person finished their steps. |
    | `SESSION_DECIDED` | The session got its result. |
    | `SESSION_REVIEWED` | Your team reviewed the session. |
    *
    * @param string $event
    *
    * @return self
    */
    public function setEvent(string $event): self
    {
        $this->initialized['event'] = true;
        $this->event = $event;
        return $this;
    }
    /**
     * Time at which it happened, in ISO 8601.
     *
     * @return string
     */
    public function getTimestamp(): string
    {
        return $this->timestamp;
    }
    /**
     * Time at which it happened, in ISO 8601.
     *
     * @param string $timestamp
     *
     * @return self
     */
    public function setTimestamp(string $timestamp): self
    {
        $this->initialized['timestamp'] = true;
        $this->timestamp = $timestamp;
        return $this;
    }
}