<?php

namespace Venne\OpenAPI\Model;

class DeletedResponse
{
    /**
     * The ID of the erased object, with its prefix.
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
}