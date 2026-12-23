<?php

namespace Venne\OpenAPI\Model;

class SessionSupportingDocumentDetails
{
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
    public string $type;
    /**
     * @var string|null
     */
    public ?string $firstName;
    /**
     * @var string|null
     */
    public ?string $lastName;
    /**
     * @var SessionAddress|null
     */
    public ?SessionAddress $address;
    /**
     * In `YYYY-MM-DD` format.
     *
     * @var string|null
     */
    public ?string $issueDate;
}