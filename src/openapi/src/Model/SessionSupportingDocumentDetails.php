<?php

namespace Venne\OpenAPI\Model;

class SessionSupportingDocumentDetails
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
     * | `PAYSLIP` | A payslip. |
     * | `PENSION_ANNUAL_STATEMENT` | An annual pension statement. |
     * | `BENEFITS_LETTER` | A benefits letter. |
     * | `HMPPS_LETTER` | A letter from HM Prison and Probation Service. |
     * | `PAYE_TAX_SUMMARY` | A PAYE tax summary. |
     * | `NHS_LETTER` | A letter from the NHS. |
     * | `BANK_STATEMENT` | A bank statement. |
     * | `CREDIT_CARD_STATEMENT` | A credit card statement. |
     * | `MORTGAGE_STATEMENT` | A mortgage statement. |
     * | `UTILITY_BILL` | A utility bill. |
     * | `MOBILE_PHONE_BILL` | A mobile phone bill. |
     *
     * @var string
     */
    protected $type;
    /**
     * @var string|null
     */
    protected $firstName;
    /**
     * @var string|null
     */
    protected $lastName;
    /**
     * @var SessionSupportingDocumentDetailsAddress|null
     */
    protected $address;
    /**
     * In `YYYY-MM-DD` format.
     *
     * @var string|null
     */
    protected $issueDate;
    /**
     * | Value | Meaning |
     * |---|---|
     * | `PAYSLIP` | A payslip. |
     * | `PENSION_ANNUAL_STATEMENT` | An annual pension statement. |
     * | `BENEFITS_LETTER` | A benefits letter. |
     * | `HMPPS_LETTER` | A letter from HM Prison and Probation Service. |
     * | `PAYE_TAX_SUMMARY` | A PAYE tax summary. |
     * | `NHS_LETTER` | A letter from the NHS. |
     * | `BANK_STATEMENT` | A bank statement. |
     * | `CREDIT_CARD_STATEMENT` | A credit card statement. |
     * | `MORTGAGE_STATEMENT` | A mortgage statement. |
     * | `UTILITY_BILL` | A utility bill. |
     * | `MOBILE_PHONE_BILL` | A mobile phone bill. |
     *
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }
    /**
    * | Value | Meaning |
    |---|---|
    | `PAYSLIP` | A payslip. |
    | `PENSION_ANNUAL_STATEMENT` | An annual pension statement. |
    | `BENEFITS_LETTER` | A benefits letter. |
    | `HMPPS_LETTER` | A letter from HM Prison and Probation Service. |
    | `PAYE_TAX_SUMMARY` | A PAYE tax summary. |
    | `NHS_LETTER` | A letter from the NHS. |
    | `BANK_STATEMENT` | A bank statement. |
    | `CREDIT_CARD_STATEMENT` | A credit card statement. |
    | `MORTGAGE_STATEMENT` | A mortgage statement. |
    | `UTILITY_BILL` | A utility bill. |
    | `MOBILE_PHONE_BILL` | A mobile phone bill. |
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
     * @return string|null
     */
    public function getFirstName(): ?string
    {
        return $this->firstName;
    }
    /**
     * @param string|null $firstName
     *
     * @return self
     */
    public function setFirstName(?string $firstName): self
    {
        $this->initialized['firstName'] = true;
        $this->firstName = $firstName;
        return $this;
    }
    /**
     * @return string|null
     */
    public function getLastName(): ?string
    {
        return $this->lastName;
    }
    /**
     * @param string|null $lastName
     *
     * @return self
     */
    public function setLastName(?string $lastName): self
    {
        $this->initialized['lastName'] = true;
        $this->lastName = $lastName;
        return $this;
    }
    /**
     * @return SessionSupportingDocumentDetailsAddress|null
     */
    public function getAddress(): ?SessionSupportingDocumentDetailsAddress
    {
        return $this->address;
    }
    /**
     * @param SessionSupportingDocumentDetailsAddress|null $address
     *
     * @return self
     */
    public function setAddress(?SessionSupportingDocumentDetailsAddress $address): self
    {
        $this->initialized['address'] = true;
        $this->address = $address;
        return $this;
    }
    /**
     * In `YYYY-MM-DD` format.
     *
     * @return string|null
     */
    public function getIssueDate(): ?string
    {
        return $this->issueDate;
    }
    /**
     * In `YYYY-MM-DD` format.
     *
     * @param string|null $issueDate
     *
     * @return self
     */
    public function setIssueDate(?string $issueDate): self
    {
        $this->initialized['issueDate'] = true;
        $this->issueDate = $issueDate;
        return $this;
    }
}