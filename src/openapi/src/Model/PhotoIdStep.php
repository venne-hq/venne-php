<?php

namespace Venne\OpenAPI\Model;

class PhotoIdStep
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
     * Always `"PHOTO_ID"`.
     *
     * @var string
     */
    protected $type;
    /**
     * | Value | Meaning |
     * |---|---|
     * | `PASS` | The step passed. |
     * | `FAIL` | The step failed. |
     * | `IN_PROGRESS` | The person hasn't finished the step. |
     *
     * @var string
     */
    protected $state;
    /**
     * Time at which the person submitted the step, in ISO 8601.
     *
     * @var string
     */
    protected $submittedAt;
    /**
     * Artefact IDs, prefixed with `art_`. Download them with [Retrieve an artefact](/api/v2/get-artefact).
     *
     * @var DocumentFiles
     */
    protected $files;
    /**
     * What was read from a photo ID.
     *
     * @var PhotoIdDocument
     */
    protected $document;
    /**
     * Checks on a photo ID. Each is left out when it doesn't apply to the document.
     *
     * @var PhotoIdStepChecks
     */
    protected $checks;
    /**
     * Always `"PHOTO_ID"`.
     *
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }
    /**
     * Always `"PHOTO_ID"`.
     *
     * @param string $type
     *
     * @return self
     */
    public function setType(string $type): self
    {
        $this->initialized['type'] = true;
        $this->type = $type;
        return $this;
    }
    /**
     * | Value | Meaning |
     * |---|---|
     * | `PASS` | The step passed. |
     * | `FAIL` | The step failed. |
     * | `IN_PROGRESS` | The person hasn't finished the step. |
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
    | `PASS` | The step passed. |
    | `FAIL` | The step failed. |
    | `IN_PROGRESS` | The person hasn't finished the step. |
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
     * Time at which the person submitted the step, in ISO 8601.
     *
     * @return string
     */
    public function getSubmittedAt(): string
    {
        return $this->submittedAt;
    }
    /**
     * Time at which the person submitted the step, in ISO 8601.
     *
     * @param string $submittedAt
     *
     * @return self
     */
    public function setSubmittedAt(string $submittedAt): self
    {
        $this->initialized['submittedAt'] = true;
        $this->submittedAt = $submittedAt;
        return $this;
    }
    /**
     * Artefact IDs, prefixed with `art_`. Download them with [Retrieve an artefact](/api/v2/get-artefact).
     *
     * @return DocumentFiles
     */
    public function getFiles(): DocumentFiles
    {
        return $this->files;
    }
    /**
     * Artefact IDs, prefixed with `art_`. Download them with [Retrieve an artefact](/api/v2/get-artefact).
     *
     * @param DocumentFiles $files
     *
     * @return self
     */
    public function setFiles(DocumentFiles $files): self
    {
        $this->initialized['files'] = true;
        $this->files = $files;
        return $this;
    }
    /**
     * What was read from a photo ID.
     *
     * @return PhotoIdDocument
     */
    public function getDocument(): PhotoIdDocument
    {
        return $this->document;
    }
    /**
     * What was read from a photo ID.
     *
     * @param PhotoIdDocument $document
     *
     * @return self
     */
    public function setDocument(PhotoIdDocument $document): self
    {
        $this->initialized['document'] = true;
        $this->document = $document;
        return $this;
    }
    /**
     * Checks on a photo ID. Each is left out when it doesn't apply to the document.
     *
     * @return PhotoIdStepChecks
     */
    public function getChecks(): PhotoIdStepChecks
    {
        return $this->checks;
    }
    /**
     * Checks on a photo ID. Each is left out when it doesn't apply to the document.
     *
     * @param PhotoIdStepChecks $checks
     *
     * @return self
     */
    public function setChecks(PhotoIdStepChecks $checks): self
    {
        $this->initialized['checks'] = true;
        $this->checks = $checks;
        return $this;
    }
}