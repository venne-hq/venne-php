<?php

namespace Venne\OpenAPI\Model;

use Venne\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Venne\OpenAPI\Runtime\AdditionalPropertiesInterface;
class AccountResponseBlockDetails implements AdditionalPropertiesInterface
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
     * | Value | Meaning |
     * |---|---|
     * | `ID_FRAUD` | The person used someone else's identity documents. |
     * | `ACCOUNT_TAKEOVER` | The person took over someone else's account or facility. |
     * | `FALSE_APPLICATION` | The person gave false details to get a product or service. |
     * | `MISUSE_OF_FACILITY` | The person misused a product or service they were given. |
     * | `SYNTHETIC_IDENTITY` | The identity is made up, or mixes real and made-up details. |
     * | `STOLEN_IDENTITY` | The person is impersonating someone else. |
     * | `OTHER` | Another reason. |
     * | `MATCHED_BLOCKED_PERSON` | The person matched someone who's already blocked. |
     *
     * @var string
     */
    protected $reason;
    /**
     * | Value | Meaning |
     * |---|---|
     * | `ID_FRAUD` | The person used someone else's identity documents. |
     * | `ACCOUNT_TAKEOVER` | The person took over someone else's account or facility. |
     * | `FALSE_APPLICATION` | The person gave false details to get a product or service. |
     * | `MISUSE_OF_FACILITY` | The person misused a product or service they were given. |
     * | `SYNTHETIC_IDENTITY` | The identity is made up, or mixes real and made-up details. |
     * | `STOLEN_IDENTITY` | The person is impersonating someone else. |
     * | `OTHER` | Another reason. |
     * | `MATCHED_BLOCKED_PERSON` | The person matched someone who's already blocked. |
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
    | `OTHER` | Another reason. |
    | `MATCHED_BLOCKED_PERSON` | The person matched someone who's already blocked. |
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
    public function definedProperties(): array
    {
        return ['reason' => ['reason', 'getReason', 'setReason']];
    }
}