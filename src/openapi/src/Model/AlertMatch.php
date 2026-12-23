<?php

namespace Venne\OpenAPI\Model;

class AlertMatch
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
     * The entity's name, as the list gives it.
     *
     * @var string
     */
    protected $caption;
    /**
     * The kind of entity, such as `PERSON`, `COMPANY` or `LEGAL_ENTITY`. New values may be added.
     *
     * @var string
     */
    protected $entityType;
    /**
     * The lists the entity appears on.
     *
     * @var list<AlertDataset>
     */
    protected $datasets;
    /**
     * How closely the entity matches the person, from 0 to 100, to one decimal place. Higher is closer.
     *
     * @var float
     */
    protected $score;
    /**
     * The entity's name, as the list gives it.
     *
     * @return string
     */
    public function getCaption(): string
    {
        return $this->caption;
    }
    /**
     * The entity's name, as the list gives it.
     *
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
     * The kind of entity, such as `PERSON`, `COMPANY` or `LEGAL_ENTITY`. New values may be added.
     *
     * @return string
     */
    public function getEntityType(): string
    {
        return $this->entityType;
    }
    /**
     * The kind of entity, such as `PERSON`, `COMPANY` or `LEGAL_ENTITY`. New values may be added.
     *
     * @param string $entityType
     *
     * @return self
     */
    public function setEntityType(string $entityType): self
    {
        $this->initialized['entityType'] = true;
        $this->entityType = $entityType;
        return $this;
    }
    /**
     * The lists the entity appears on.
     *
     * @return list<AlertDataset>
     */
    public function getDatasets(): array
    {
        return $this->datasets;
    }
    /**
     * The lists the entity appears on.
     *
     * @param list<AlertDataset> $datasets
     *
     * @return self
     */
    public function setDatasets(array $datasets): self
    {
        $this->initialized['datasets'] = true;
        $this->datasets = $datasets;
        return $this;
    }
    /**
     * How closely the entity matches the person, from 0 to 100, to one decimal place. Higher is closer.
     *
     * @return float
     */
    public function getScore(): float
    {
        return $this->score;
    }
    /**
     * How closely the entity matches the person, from 0 to 100, to one decimal place. Higher is closer.
     *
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
}