<?php

namespace Venne\OpenAPI\Model;

class DeletedResponse
{
    /**
     * The ID of the object, with its prefix.
     *
     * @var string
     */
    public string $id;
    /**
     * Always `true`.
     *
     * @var bool
     */
    public bool $deleted;
    /**
     * The ID of the account this one was merged into, prefixed with `acc_`. Present only on a merged account.
     *
     * @var string
     */
    public string $mergedInto;
}