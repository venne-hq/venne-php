<?php

namespace Venne\OpenAPI\Model;

class PhotoIdStep
{
    /**
     * Always `"PHOTO_ID"`.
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
     * Time at which the person submitted the step, in ISO 8601.
     *
     * @var string
     */
    public string $submittedAt;
    /**
     * Artefact IDs, prefixed with `art_`. Download them with [Retrieve an artefact](/api/v2/get-artefact).
     *
     * @var DocumentFiles
     */
    public DocumentFiles $files;
    /**
     * What was read from a photo ID.
     *
     * @var PhotoIdDocument
     */
    public PhotoIdDocument $document;
    /**
     * Checks on a photo ID. Each is left out when it doesn't apply to the document.
     *
     * @var PhotoIdStepChecks
     */
    public PhotoIdStepChecks $checks;
}