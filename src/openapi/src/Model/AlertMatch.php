<?php

namespace Venne\OpenAPI\Model;

class AlertMatch
{
    /**
     * The entity's name, as the list gives it.
     *
     * @var string
     */
    public string $caption;
    /**
     * The kind of entity, such as `PERSON`, `COMPANY` or `LEGAL_ENTITY`. New values may be added.
     *
     * @var string
     */
    public string $entityType;
    /**
     * The lists the entity appears on.
     *
     * @var list<AlertDataset>
     */
    public array $datasets;
    /**
     * How closely the entity matches the person, from 0 to 100, to one decimal place. Higher is closer.
     *
     * @var float
     */
    public float $score;
}