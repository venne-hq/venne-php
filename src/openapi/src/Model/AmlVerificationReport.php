<?php

namespace Venne\OpenAPI\Model;

class AmlVerificationReport
{
    /**
     * @var string
     */
    public string $state;
    /**
     * Construct a type with a set of properties K of type T
     *
     * @var RecordAmlVerificationChecksCheckResult
     */
    public RecordAmlVerificationChecksCheckResult $checks;
}