<?php

namespace Venne\OpenAPI\Model;

class RiskCheckAdverseMediaReport
{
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
    public string $state;
    /**
     * Every article the search found.
     *
     * @var list<RiskCheckAdverseMediaArticle>
     */
    public array $articles;
}