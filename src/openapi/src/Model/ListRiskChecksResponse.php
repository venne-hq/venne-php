<?php

namespace Venne\OpenAPI\Model;

class ListRiskChecksResponse
{
    /**
     * The risk checks on this page, newest first.
     *
     * @var list<RiskCheckResponse>
     */
    public array $data;
    /**
     * Whether there are more risk checks after this page.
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