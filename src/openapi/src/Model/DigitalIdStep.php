<?php

namespace Venne\OpenAPI\Model;

class DigitalIdStep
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
     * Always `"DIGITAL_ID"`.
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
     * Why an eVisa couldn't be checked. Left out otherwise.
     * 
     * | Value | Meaning |
     * |---|---|
     * | `SHARE_CODE_LOCKED` | The share code is locked after too many tries. |
     * | `SERVICE_UNAVAILABLE` | The Home Office service couldn't be reached. |
     *
     * @var string
     */
    protected $reason;
    /**
     * A digital ID's files, as artefact IDs. An eVisa has its document and the holder's photo.
     *
     * @var DigitalIdFiles
     */
    protected $files;
    /**
     * What was read from a digital ID. Fields a provider doesn't return are `null`.
     *
     * @var DigitalIdDocument
     */
    protected $document;
    /**
     * Checks on a digital ID. Each is left out when it doesn't apply.
     *
     * @var DigitalIdStepChecks
     */
    protected $checks;
    /**
     * Always `"DIGITAL_ID"`.
     *
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }
    /**
     * Always `"DIGITAL_ID"`.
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
     * Why an eVisa couldn't be checked. Left out otherwise.
     * 
     * | Value | Meaning |
     * |---|---|
     * | `SHARE_CODE_LOCKED` | The share code is locked after too many tries. |
     * | `SERVICE_UNAVAILABLE` | The Home Office service couldn't be reached. |
     *
     * @return string
     */
    public function getReason(): string
    {
        return $this->reason;
    }
    /**
    * Why an eVisa couldn't be checked. Left out otherwise.
    
    | Value | Meaning |
    |---|---|
    | `SHARE_CODE_LOCKED` | The share code is locked after too many tries. |
    | `SERVICE_UNAVAILABLE` | The Home Office service couldn't be reached. |
    *
    * @param string $reason
    *
    * @return self
    */
    public function setReason(string $reason): self
    {
        $this->initialized['reason'] = true;
        $this->reason = $reason;
        return $this;
    }
    /**
     * A digital ID's files, as artefact IDs. An eVisa has its document and the holder's photo.
     *
     * @return DigitalIdFiles
     */
    public function getFiles(): DigitalIdFiles
    {
        return $this->files;
    }
    /**
     * A digital ID's files, as artefact IDs. An eVisa has its document and the holder's photo.
     *
     * @param DigitalIdFiles $files
     *
     * @return self
     */
    public function setFiles(DigitalIdFiles $files): self
    {
        $this->initialized['files'] = true;
        $this->files = $files;
        return $this;
    }
    /**
     * What was read from a digital ID. Fields a provider doesn't return are `null`.
     *
     * @return DigitalIdDocument
     */
    public function getDocument(): DigitalIdDocument
    {
        return $this->document;
    }
    /**
     * What was read from a digital ID. Fields a provider doesn't return are `null`.
     *
     * @param DigitalIdDocument $document
     *
     * @return self
     */
    public function setDocument(DigitalIdDocument $document): self
    {
        $this->initialized['document'] = true;
        $this->document = $document;
        return $this;
    }
    /**
     * Checks on a digital ID. Each is left out when it doesn't apply.
     *
     * @return DigitalIdStepChecks
     */
    public function getChecks(): DigitalIdStepChecks
    {
        return $this->checks;
    }
    /**
     * Checks on a digital ID. Each is left out when it doesn't apply.
     *
     * @param DigitalIdStepChecks $checks
     *
     * @return self
     */
    public function setChecks(DigitalIdStepChecks $checks): self
    {
        $this->initialized['checks'] = true;
        $this->checks = $checks;
        return $this;
    }
}