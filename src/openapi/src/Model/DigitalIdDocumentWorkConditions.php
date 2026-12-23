<?php

namespace Venne\OpenAPI\Model;

use Venne\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Venne\OpenAPI\Runtime\AdditionalPropertiesInterface;
class DigitalIdDocumentWorkConditions implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var array
     */
    protected $initialized = [];
    public function isInitialized($property): bool
    {
        return array_key_exists($property, $this->initialized);
    }
    /**
     * @var string|null
     */
    protected $maxWeeklyHours;
    /**
     * @var string|null
     */
    protected $noSelfEmployment;
    /**
     * @return string|null
     */
    public function getMaxWeeklyHours(): ?string
    {
        return $this->maxWeeklyHours;
    }
    /**
     * @param string|null $maxWeeklyHours
     *
     * @return self
     */
    public function setMaxWeeklyHours(?string $maxWeeklyHours): self
    {
        $this->initialized['maxWeeklyHours'] = true;
        $this->maxWeeklyHours = $maxWeeklyHours;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getNoSelfEmployment(): ?string
    {
        return $this->noSelfEmployment;
    }
    /**
     * @param string|null $noSelfEmployment
     *
     * @return self
     */
    public function setNoSelfEmployment(?string $noSelfEmployment): self
    {
        $this->initialized['noSelfEmployment'] = true;
        $this->noSelfEmployment = $noSelfEmployment;
        return $this;
    }
    public function definedProperties(): array
    {
        return ['maxWeeklyHours' => ['max_weekly_hours', 'getMaxWeeklyHours', 'setMaxWeeklyHours'], 'noSelfEmployment' => ['no_self_employment', 'getNoSelfEmployment', 'setNoSelfEmployment']];
    }
}