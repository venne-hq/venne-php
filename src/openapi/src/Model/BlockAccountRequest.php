<?php

namespace Venne\OpenAPI\Model;

class BlockAccountRequest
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
     * | `ID_FRAUD` | The person used someone else's identity documents. |
     * | `ACCOUNT_TAKEOVER` | The person took over someone else's account or facility. |
     * | `FALSE_APPLICATION` | The person gave false details to get a product or service. |
     * | `MISUSE_OF_FACILITY` | The person misused a product or service they were given. |
     * | `SYNTHETIC_IDENTITY` | The identity is made up, or mixes real and made-up details. |
     * | `STOLEN_IDENTITY` | The person is impersonating someone else. |
     * | `OTHER` | Another reason, given in `description`. |
     *
     * @var string
     */
    protected $reason;
    /**
     * What happened, in your own words. Required when `reason` is `OTHER`. Up to 500 characters.
     *
     * @var string
     */
    protected $description;
    /**
     * | Value | Meaning |
     * |---|---|
     * | `ID_FRAUD` | The person used someone else's identity documents. |
     * | `ACCOUNT_TAKEOVER` | The person took over someone else's account or facility. |
     * | `FALSE_APPLICATION` | The person gave false details to get a product or service. |
     * | `MISUSE_OF_FACILITY` | The person misused a product or service they were given. |
     * | `SYNTHETIC_IDENTITY` | The identity is made up, or mixes real and made-up details. |
     * | `STOLEN_IDENTITY` | The person is impersonating someone else. |
     * | `OTHER` | Another reason, given in `description`. |
     *
     * @return string
     */
    public function getReason(): string
    {
        return $this->reason;
    }
    /**
    * | Value | Meaning |
    |---|---|
    | `ID_FRAUD` | The person used someone else's identity documents. |
    | `ACCOUNT_TAKEOVER` | The person took over someone else's account or facility. |
    | `FALSE_APPLICATION` | The person gave false details to get a product or service. |
    | `MISUSE_OF_FACILITY` | The person misused a product or service they were given. |
    | `SYNTHETIC_IDENTITY` | The identity is made up, or mixes real and made-up details. |
    | `STOLEN_IDENTITY` | The person is impersonating someone else. |
    | `OTHER` | Another reason, given in `description`. |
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
     * What happened, in your own words. Required when `reason` is `OTHER`. Up to 500 characters.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * What happened, in your own words. Required when `reason` is `OTHER`. Up to 500 characters.
     *
     * @param string $description
     *
     * @return self
     */
    public function setDescription(string $description): self
    {
        $this->initialized['description'] = true;
        $this->description = $description;
        return $this;
    }
}