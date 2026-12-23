<?php

namespace Venne\OpenAPI\Model;

class ListRiskChecksResponse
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
     * The risk checks on this page, newest first.
     *
     * @var list<RiskCheckResponse>
     */
    protected $data;
    /**
     * Whether there are more risk checks after this page.
     *
     * @var bool
     */
    protected $hasMore;
    /**
     * Send it as `cursor` to get the next page. `null` on the last page.
     *
     * @var string|null
     */
    protected $nextCursor;
    /**
     * The risk checks on this page, newest first.
     *
     * @return list<RiskCheckResponse>
     */
    public function getData(): array
    {
        return $this->data;
    }
    /**
     * The risk checks on this page, newest first.
     *
     * @param list<RiskCheckResponse> $data
     *
     * @return self
     */
    public function setData(array $data): self
    {
        $this->initialized['data'] = true;
        $this->data = $data;
        return $this;
    }
    /**
     * Whether there are more risk checks after this page.
     *
     * @return bool
     */
    public function getHasMore(): bool
    {
        return $this->hasMore;
    }
    /**
     * Whether there are more risk checks after this page.
     *
     * @param bool $hasMore
     *
     * @return self
     */
    public function setHasMore(bool $hasMore): self
    {
        $this->initialized['hasMore'] = true;
        $this->hasMore = $hasMore;
        return $this;
    }
    /**
     * Send it as `cursor` to get the next page. `null` on the last page.
     *
     * @return string|null
     */
    public function getNextCursor(): ?string
    {
        return $this->nextCursor;
    }
    /**
     * Send it as `cursor` to get the next page. `null` on the last page.
     *
     * @param string|null $nextCursor
     *
     * @return self
     */
    public function setNextCursor(?string $nextCursor): self
    {
        $this->initialized['nextCursor'] = true;
        $this->nextCursor = $nextCursor;
        return $this;
    }
}