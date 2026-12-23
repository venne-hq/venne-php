<?php

namespace Venne\OpenAPI\Model;

class SessionAmlMatch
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
     * @var string
     */
    protected $id;
    /**
     * @var string
     */
    protected $caption;
    /**
     * @var float
     */
    protected $score;
    /**
     * The lists the entry is on.
     *
     * @var list<SessionAmlDataset>
     */
    protected $datasets;
    /**
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * @param string $id
     *
     * @return self
     */
    public function setId(string $id): self
    {
        $this->initialized['id'] = true;
        $this->id = $id;
        return $this;
    }
    /**
     * @return string
     */
    public function getCaption(): string
    {
        return $this->caption;
    }
    /**
     * @param string $caption
     *
     * @return self
     */
    public function setCaption(string $caption): self
    {
        $this->initialized['caption'] = true;
        $this->caption = $caption;
        return $this;
    }
    /**
     * @return float
     */
    public function getScore(): float
    {
        return $this->score;
    }
    /**
     * @param float $score
     *
     * @return self
     */
    public function setScore(float $score): self
    {
        $this->initialized['score'] = true;
        $this->score = $score;
        return $this;
    }
    /**
     * The lists the entry is on.
     *
     * @return list<SessionAmlDataset>
     */
    public function getDatasets(): array
    {
        return $this->datasets;
    }
    /**
     * The lists the entry is on.
     *
     * @param list<SessionAmlDataset> $datasets
     *
     * @return self
     */
    public function setDatasets(array $datasets): self
    {
        $this->initialized['datasets'] = true;
        $this->datasets = $datasets;
        return $this;
    }
}