<?php

namespace Venne\OpenAPI\Model;

class SessionSupportingDocument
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
     * | `PASS` | The step passed. |
     * | `FAIL` | The step failed. |
     * | `IN_PROGRESS` | The person hasn't finished the step. |
     *
     * @var string
     */
    protected $state;
    /**
     * Time at which the person submitted the document, in ISO 8601.
     *
     * @var string
     */
    protected $submittedAt;
    /**
     * The document's artefact ID, prefixed with `art_`.
     *
     * @var string|null
     */
    protected $file;
    /**
     * What was read from a supporting document.
     *
     * @var SessionSupportingDocumentDetails
     */
    protected $document;
    /**
     * Checks on a supporting document. Each is left out when it doesn't apply.
     *
     * @var SupportingDocumentChecks
     */
    protected $checks;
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
     * Time at which the person submitted the document, in ISO 8601.
     *
     * @return string
     */
    public function getSubmittedAt(): string
    {
        return $this->submittedAt;
    }
    /**
     * Time at which the person submitted the document, in ISO 8601.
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
     * The document's artefact ID, prefixed with `art_`.
     *
     * @return string|null
     */
    public function getFile(): ?string
    {
        return $this->file;
    }
    /**
     * The document's artefact ID, prefixed with `art_`.
     *
     * @param string|null $file
     *
     * @return self
     */
    public function setFile(?string $file): self
    {
        $this->initialized['file'] = true;
        $this->file = $file;
        return $this;
    }
    /**
     * What was read from a supporting document.
     *
     * @return SessionSupportingDocumentDetails
     */
    public function getDocument(): SessionSupportingDocumentDetails
    {
        return $this->document;
    }
    /**
     * What was read from a supporting document.
     *
     * @param SessionSupportingDocumentDetails $document
     *
     * @return self
     */
    public function setDocument(SessionSupportingDocumentDetails $document): self
    {
        $this->initialized['document'] = true;
        $this->document = $document;
        return $this;
    }
    /**
     * Checks on a supporting document. Each is left out when it doesn't apply.
     *
     * @return SupportingDocumentChecks
     */
    public function getChecks(): SupportingDocumentChecks
    {
        return $this->checks;
    }
    /**
     * Checks on a supporting document. Each is left out when it doesn't apply.
     *
     * @param SupportingDocumentChecks $checks
     *
     * @return self
     */
    public function setChecks(SupportingDocumentChecks $checks): self
    {
        $this->initialized['checks'] = true;
        $this->checks = $checks;
        return $this;
    }
}