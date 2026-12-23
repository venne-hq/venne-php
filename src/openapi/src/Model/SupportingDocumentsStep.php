<?php

namespace Venne\OpenAPI\Model;

class SupportingDocumentsStep
{
    /**
     * Always `"SUPPORTING_DOCUMENT"`.
     *
     * @var string
     */
    public string $type;
    /**
     * | Value | Meaning |
     * |---|---|
     * | `PASS` | The step passed. |
     * | `FAIL` | The step failed. |
     * | `IN_PROGRESS` | The person hasn't finished the step. |
     *
     * @var string
     */
    public string $state;
    /**
     * Every document the flow asks for.
     *
     * @var list<SessionSupportingDocument>
     */
    public array $documents;
}