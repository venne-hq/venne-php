<?php

namespace Venne\OpenAPI\Model;

class AdverseMediaRiskReport
{
    /**
     * The screening outcome, or `NOT_PERFORMED` when the search couldn't run
     *
     * @var string
     */
    public $state;
    /**
     * Every article the search found
     *
     * @var list<AdverseMediaRiskArticle>
     */
    public array $articles;
}