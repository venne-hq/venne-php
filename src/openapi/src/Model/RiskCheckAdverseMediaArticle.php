<?php

namespace Venne\OpenAPI\Model;

class RiskCheckAdverseMediaArticle
{
    /**
     * The article's headline.
     *
     * @var string
     */
    public string $title;
    /**
     * The article's URL.
     *
     * @var string
     */
    public string $link;
    /**
     * The publication's name.
     *
     * @var string
     */
    public string $source;
    /**
     * Time at which the article was published, in ISO 8601. `null` when it isn't known.
     *
     * @var string|null
     */
    public ?string $publishedAt;
    /**
     * A short extract from the article.
     *
     * @var string
     */
    public string $snippet;
    /**
     * | Value | Meaning |
     * |---|---|
     * | `PASS` | It raises no concern. |
     * | `REVIEW` | Read it before you decide. |
     * | `FAIL` | It accuses the person of wrongdoing linked to fraud or financial crime. |
     *
     * @var string
     */
    public string $level;
    /**
     * Why the article got its `level`.
     *
     * @var string
     */
    public string $reason;
}