<?php

namespace Venne\OpenAPI\Model;

class AdverseMediaRiskArticle
{
    /**
     * Headline of the news article
     *
     * @var string
     */
    public string $title;
    /**
     * URL to the original article
     *
     * @var string
     */
    public string $link;
    /**
     * Name of the publication
     *
     * @var string
     */
    public string $source;
    /**
     * Publication date as an ISO 8601 timestamp, or null if the date could not be determined
     *
     * @var string|null
     */
    public ?string $publishedAt;
    /**
     * Short excerpt from the article
     *
     * @var string
     */
    public string $snippet;
    /**
     * @var string
     */
    public string $level;
    /**
     * Why the article was given its level
     *
     * @var string
     */
    public string $reason;
}