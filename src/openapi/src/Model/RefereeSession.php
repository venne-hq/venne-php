<?php

namespace Venne\OpenAPI\Model;

class RefereeSession
{
    /**
     * The session's status, or `VOUCH_COMPLETED` once the referee has answered.
     *
     * @var string
     */
    public string $status;
    /**
     * A person's details. Each is `null` when it wasn't collected.
     *
     * @var SessionPersonDetails
     */
    public SessionPersonDetails $requestedDetails;
    /**
     * A person's details. Each is `null` when it wasn't collected.
     *
     * @var SessionPersonDetails
     */
    public SessionPersonDetails $verifiedOutputs;
    /**
     * What the referee did in their own session.
     *
     * @var RefereeSessionChecks
     */
    public RefereeSessionChecks $checks;
    /**
     * The fraud, sanctions and online footprint signals found for the person.
     *
     * @var SessionRisk
     */
    public SessionRisk $risk;
}