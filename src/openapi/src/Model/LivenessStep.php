<?php

namespace Venne\OpenAPI\Model;

class LivenessStep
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
     * When the scan was taken, in ISO 8601. `null` until it is.
     *
     * @var string|null
     */
    protected $takenAt;
    /**
     * The scan's artefact ID, prefixed with `art_`, or `null` until it's taken.
     *
     * @var string|null
     */
    protected $file;
    /**
     * Checks on the liveness scan.
     *
     * @var LivenessChecks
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
     * When the scan was taken, in ISO 8601. `null` until it is.
     *
     * @return string|null
     */
    public function getTakenAt(): ?string
    {
        return $this->takenAt;
    }
    /**
     * When the scan was taken, in ISO 8601. `null` until it is.
     *
     * @param string|null $takenAt
     *
     * @return self
     */
    public function setTakenAt(?string $takenAt): self
    {
        $this->initialized['takenAt'] = true;
        $this->takenAt = $takenAt;
        return $this;
    }
    /**
     * The scan's artefact ID, prefixed with `art_`, or `null` until it's taken.
     *
     * @return string|null
     */
    public function getFile(): ?string
    {
        return $this->file;
    }
    /**
     * The scan's artefact ID, prefixed with `art_`, or `null` until it's taken.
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
     * Checks on the liveness scan.
     *
     * @return LivenessChecks
     */
    public function getChecks(): LivenessChecks
    {
        return $this->checks;
    }
    /**
     * Checks on the liveness scan.
     *
     * @param LivenessChecks $checks
     *
     * @return self
     */
    public function setChecks(LivenessChecks $checks): self
    {
        $this->initialized['checks'] = true;
        $this->checks = $checks;
        return $this;
    }
}