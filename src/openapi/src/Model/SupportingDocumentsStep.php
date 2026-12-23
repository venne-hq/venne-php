<?php

namespace Venne\OpenAPI\Model;

class SupportingDocumentsStep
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
     * Always `"SUPPORTING_DOCUMENT"`.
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
     * Every document the flow asks for.
     *
     * @var list<SessionSupportingDocument>
     */
    protected $documents;
    /**
     * Always `"SUPPORTING_DOCUMENT"`.
     *
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }
    /**
     * Always `"SUPPORTING_DOCUMENT"`.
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
     * Every document the flow asks for.
     *
     * @return list<SessionSupportingDocument>
     */
    public function getDocuments(): array
    {
        return $this->documents;
    }
    /**
     * Every document the flow asks for.
     *
     * @param list<SessionSupportingDocument> $documents
     *
     * @return self
     */
    public function setDocuments(array $documents): self
    {
        $this->initialized['documents'] = true;
        $this->documents = $documents;
        return $this;
    }
}