<?php

namespace Venne\OpenAPI\Model;

class DocumentFieldsCheck
{
    /**
     * | Value | Meaning |
     * |---|---|
     * | `PASS` | The check passed. |
     * | `FAIL` | The check failed. `reason` says how, when it could fail more than one way. |
     * | `INCONCLUSIVE` | What the check needs couldn't be read. `reason` says why, when it isn't that. |
     * | `NOT_PERFORMED` | The check didn't run. |
     *
     * @var string
     */
    public string $state;
    /**
     * How confident the check was, from 0 to 100. Present on checks that score.
     *
     * @var float|null
     */
    public ?float $score;
    /**
     * | Value | Meaning |
     * |---|---|
     * | `INCOMPLETE` | Some fields couldn't be read. |
     * | `UNREADABLE` | None could. |
     * | `PASSWORD_PROTECTED` | The file is protected by a password. |
     * | `DAMAGED_FILE` | The file couldn't be opened. |
     *
     * @var string
     */
    public string $reason;
}