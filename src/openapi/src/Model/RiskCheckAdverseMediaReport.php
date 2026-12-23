<?php

namespace Venne\OpenAPI\Model;

class RiskCheckAdverseMediaReport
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
     * | `PASS` | No article raises a concern. |
     * | `REVIEW` | An article has `level` `REVIEW`, and none has `FAIL`. |
     * | `FAIL` | An article has `level` `FAIL`. |
     * | `NOT_PERFORMED` | The search couldn't run. |
     *
     * @var string
     */
    protected $state;
    /**
     * Every article the search found.
     *
     * @var list<RiskCheckAdverseMediaArticle>
     */
    protected $articles;
    /**
     * | Value | Meaning |
     * |---|---|
     * | `PASS` | No article raises a concern. |
     * | `REVIEW` | An article has `level` `REVIEW`, and none has `FAIL`. |
     * | `FAIL` | An article has `level` `FAIL`. |
     * | `NOT_PERFORMED` | The search couldn't run. |
     *
     * @return string
     */
    public function getState(): string
    {
        return $this->state;
    }
    /**
    * | Value | Meaning |
    |---|---|
    | `PASS` | No article raises a concern. |
    | `REVIEW` | An article has `level` `REVIEW`, and none has `FAIL`. |
    | `FAIL` | An article has `level` `FAIL`. |
    | `NOT_PERFORMED` | The search couldn't run. |
    *
    * @param string $state
    *
    * @return self
    */
    public function setState(string $state): self
    {
        $this->initialized['state'] = true;
        $this->state = $state;
        return $this;
    }
    /**
     * Every article the search found.
     *
     * @return list<RiskCheckAdverseMediaArticle>
     */
    public function getArticles(): array
    {
        return $this->articles;
    }
    /**
     * Every article the search found.
     *
     * @param list<RiskCheckAdverseMediaArticle> $articles
     *
     * @return self
     */
    public function setArticles(array $articles): self
    {
        $this->initialized['articles'] = true;
        $this->articles = $articles;
        return $this;
    }
}