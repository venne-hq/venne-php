<?php

namespace Venne\OpenAPI\Model;

class ListAlertsResponse
{
    /**
     * The alerts on this page, newest first.
     *
     * @var list<AmlAlertResponse|FraudAlertResponse>
     */
    public array $data;
    /**
     * Whether there are more alerts after this page.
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