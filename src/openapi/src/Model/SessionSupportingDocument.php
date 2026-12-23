<?php

namespace Venne\OpenAPI\Model;

class SessionSupportingDocument
{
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
     * Time at which the person submitted the document, in ISO 8601.
     *
     * @var string
     */
    public string $submittedAt;
    /**
     * The document's artefact ID, prefixed with `art_`.
     *
     * @var string|null
     */
    public ?string $file;
    /**
     * What was read from a supporting document.
     *
     * @var SessionSupportingDocumentDetails
     */
    public SessionSupportingDocumentDetails $document;
    /**
     * Checks on a supporting document. Each is left out when it doesn't apply.
     *
     * @var SupportingDocumentChecks
     */
    public SupportingDocumentChecks $checks;
}