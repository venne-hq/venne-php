<?php

namespace Venne\OpenAPI\Model;

class PhotoIdStepChecks
{
    /**
     * One check's result.
     *
     * @var SessionCheck
     */
    public SessionCheck $fieldsComplete;
    /**
     * One check's result.
     *
     * @var SessionCheck
     */
    public SessionCheck $documentTypeAccepted;
    /**
     * An issuing country check.
     *
     * @var IssuingCountryCheck
     */
    public IssuingCountryCheck $issuingCountryAccepted;
    /**
     * One check's result.
     *
     * @var SessionCheck
     */
    public SessionCheck $facePresent;
    /**
     * A check that the document is the type it claims to be.
     *
     * @var DocumentRecognisedCheck
     */
    public DocumentRecognisedCheck $documentRecognised;
    /**
     * One check's result.
     *
     * @var SessionCheck
     */
    public SessionCheck $datesValid;
    /**
     * A check that the document isn't a specimen.
     *
     * @var NotSampleCheck
     */
    public NotSampleCheck $notSample;
    /**
     * A check that the document wasn't tampered with.
     *
     * @var NotTamperedCheck
     */
    public NotTamperedCheck $notTampered;
    /**
     * An expiry check.
     *
     * @var NotExpiredCheck
     */
    public NotExpiredCheck $notExpired;
    /**
     * A name check. `reason` is left out when the state says it all.
     *
     * @var NameMatchCheck
     */
    public NameMatchCheck $nameMatch;
    /**
     * One check's result.
     *
     * @var SessionCheck
     */
    public SessionCheck $dateOfBirthMatch;
    /**
     * One check's result.
     *
     * @var SessionCheck
     */
    public SessionCheck $mrzMatch;
    /**
     * One check's result.
     *
     * @var SessionCheck
     */
    public SessionCheck $mrzFormatValid;
    /**
     * One check's result.
     *
     * @var SessionCheck
     */
    public SessionCheck $photoStripVisible;
    /**
     * A check of the document's security features.
     *
     * @var SecurityFeaturesCheck
     */
    public SecurityFeaturesCheck $securityFeaturesPresent;
    /**
     * One check's result.
     *
     * @var SessionCheck
     */
    public SessionCheck $documentNumberValid;
    /**
     * A check against the issuer's record.
     *
     * @var IssuerRecordCheck
     */
    public IssuerRecordCheck $issuerRecordMatch;
    /**
     * One check's result.
     *
     * @var SessionCheck
     */
    public SessionCheck $over18;
    /**
     * One check's result.
     *
     * @var SessionCheck
     */
    public SessionCheck $notThePerson;
}