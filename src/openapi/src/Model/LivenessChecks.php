<?php

namespace Venne\OpenAPI\Model;

class LivenessChecks
{
    /**
     * One check's result.
     *
     * @var SessionCheck
     */
    public SessionCheck $livePerson;
    /**
     * One check's result.
     *
     * @var SessionCheck
     */
    public SessionCheck $faceMatch;
    /**
     * One check's result.
     *
     * @var SessionCheck
     */
    public SessionCheck $notThePerson;
}