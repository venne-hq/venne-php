<?php

namespace Venne\OpenAPI\Model;

class ListSessionsResponse
{
    /**
     * The verification sessions on this page, newest first.
     *
     * @var list<RetrieveSessionResponse>
     */
    public array $data;
    /**
     * Whether there are more verification sessions after this page.
     *
     * @var bool
     */
    public bool $hasMore;
    /**
     * Send it as `cursor` to get the next page. `null` on the last page.
     *
     * @var string|null
     */
    public ?string $nextCursor;
}