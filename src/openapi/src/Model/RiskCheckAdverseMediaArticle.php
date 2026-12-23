<?php

namespace Venne\OpenAPI\Model;

class RiskCheckAdverseMediaArticle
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
     * The article's headline.
     *
     * @var string
     */
    protected $title;
    /**
     * The article's URL.
     *
     * @var string
     */
    protected $link;
    /**
     * The publication's name.
     *
     * @var string
     */
    protected $source;
    /**
     * Time at which the article was published, in ISO 8601. `null` when it isn't known.
     *
     * @var string|null
     */
    protected $publishedAt;
    /**
     * A short extract from the article.
     *
     * @var string
     */
    protected $snippet;
    /**
     * | Value | Meaning |
     * |---|---|
     * | `PASS` | It raises no concern. |
     * | `REVIEW` | Read it before you decide. |
     * | `FAIL` | It accuses the person of wrongdoing linked to fraud or financial crime. |
     *
     * @var string
     */
    protected $level;
    /**
     * Why the article got its `level`.
     *
     * @var string
     */
    protected $reason;
    /**
     * The article's headline.
     *
     * @return string
     */
    public function getTitle(): string
    {
        return $this->title;
    }
    /**
     * The article's headline.
     *
     * @param string $title
     *
     * @return self
     */
    public function setTitle(string $title): self
    {
        $this->initialized['title'] = true;
        $this->title = $title;
        return $this;
    }
    /**
     * The article's URL.
     *
     * @return string
     */
    public function getLink(): string
    {
        return $this->link;
    }
    /**
     * The article's URL.
     *
     * @param string $link
     *
     * @return self
     */
    public function setLink(string $link): self
    {
        $this->initialized['link'] = true;
        $this->link = $link;
        return $this;
    }
    /**
     * The publication's name.
     *
     * @return string
     */
    public function getSource(): string
    {
        return $this->source;
    }
    /**
     * The publication's name.
     *
     * @param string $source
     *
     * @return self
     */
    public function setSource(string $source): self
    {
        $this->initialized['source'] = true;
        $this->source = $source;
        return $this;
    }
    /**
     * Time at which the article was published, in ISO 8601. `null` when it isn't known.
     *
     * @return string|null
     */
    public function getPublishedAt(): ?string
    {
        return $this->publishedAt;
    }
    /**
     * Time at which the article was published, in ISO 8601. `null` when it isn't known.
     *
     * @param string|null $publishedAt
     *
     * @return self
     */
    public function setPublishedAt(?string $publishedAt): self
    {
        $this->initialized['publishedAt'] = true;
        $this->publishedAt = $publishedAt;
        return $this;
    }
    /**
     * A short extract from the article.
     *
     * @return string
     */
    public function getSnippet(): string
    {
        return $this->snippet;
    }
    /**
     * A short extract from the article.
     *
     * @param string $snippet
     *
     * @return self
     */
    public function setSnippet(string $snippet): self
    {
        $this->initialized['snippet'] = true;
        $this->snippet = $snippet;
        return $this;
    }
    /**
     * | Value | Meaning |
     * |---|---|
     * | `PASS` | It raises no concern. |
     * | `REVIEW` | Read it before you decide. |
     * | `FAIL` | It accuses the person of wrongdoing linked to fraud or financial crime. |
     *
     * @return string
     */
    public function getLevel(): string
    {
        return $this->level;
    }
    /**
    * | Value | Meaning |
    |---|---|
    | `PASS` | It raises no concern. |
    | `REVIEW` | Read it before you decide. |
    | `FAIL` | It accuses the person of wrongdoing linked to fraud or financial crime. |
    *
    * @param string $level
    *
    * @return self
    */
    public function setLevel(string $level): self
    {
        $this->initialized['level'] = true;
        $this->level = $level;
        return $this;
    }
    /**
     * Why the article got its `level`.
     *
     * @return string
     */
    public function getReason(): string
    {
        return $this->reason;
    }
    /**
     * Why the article got its `level`.
     *
     * @param string $reason
     *
     * @return self
     */
    public function setReason(string $reason): self
    {
        $this->initialized['reason'] = true;
        $this->reason = $reason;
        return $this;
    }
}