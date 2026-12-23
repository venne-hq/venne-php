<?php

namespace Venne\OpenAPI\Model;

class PhotoIdStepChecks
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
     * One check's result.
     *
     * @var SessionCheck
     */
    protected $fieldsComplete;
    /**
     * One check's result.
     *
     * @var SessionCheck
     */
    protected $documentTypeAccepted;
    /**
     * An issuing country check.
     *
     * @var IssuingCountryCheck
     */
    protected $issuingCountryAccepted;
    /**
     * One check's result.
     *
     * @var SessionCheck
     */
    protected $facePresent;
    /**
     * A check that the document is the type it claims to be.
     *
     * @var DocumentRecognisedCheck
     */
    protected $documentRecognised;
    /**
     * One check's result.
     *
     * @var SessionCheck
     */
    protected $datesValid;
    /**
     * A check that the document isn't a specimen.
     *
     * @var NotSampleCheck
     */
    protected $notSample;
    /**
     * A check that the document wasn't tampered with.
     *
     * @var NotTamperedCheck
     */
    protected $notTampered;
    /**
     * An expiry check.
     *
     * @var NotExpiredCheck
     */
    protected $notExpired;
    /**
     * A name check. `reason` is left out when the state says it all.
     *
     * @var NameMatchCheck
     */
    protected $nameMatch;
    /**
     * One check's result.
     *
     * @var SessionCheck
     */
    protected $dateOfBirthMatch;
    /**
     * One check's result.
     *
     * @var SessionCheck
     */
    protected $mrzMatch;
    /**
     * One check's result.
     *
     * @var SessionCheck
     */
    protected $mrzFormatValid;
    /**
     * One check's result.
     *
     * @var SessionCheck
     */
    protected $photoStripVisible;
    /**
     * A check of the document's security features.
     *
     * @var SecurityFeaturesCheck
     */
    protected $securityFeaturesPresent;
    /**
     * One check's result.
     *
     * @var SessionCheck
     */
    protected $documentNumberValid;
    /**
     * A check against the issuer's record.
     *
     * @var IssuerRecordCheck
     */
    protected $issuerRecordMatch;
    /**
     * One check's result.
     *
     * @var SessionCheck
     */
    protected $over18;
    /**
     * One check's result.
     *
     * @var SessionCheck
     */
    protected $notThePerson;
    /**
     * One check's result.
     *
     * @return SessionCheck
     */
    public function getFieldsComplete(): SessionCheck
    {
        return $this->fieldsComplete;
    }
    /**
     * One check's result.
     *
     * @param SessionCheck $fieldsComplete
     *
     * @return self
     */
    public function setFieldsComplete(SessionCheck $fieldsComplete): self
    {
        $this->initialized['fieldsComplete'] = true;
        $this->fieldsComplete = $fieldsComplete;
        return $this;
    }
    /**
     * One check's result.
     *
     * @return SessionCheck
     */
    public function getDocumentTypeAccepted(): SessionCheck
    {
        return $this->documentTypeAccepted;
    }
    /**
     * One check's result.
     *
     * @param SessionCheck $documentTypeAccepted
     *
     * @return self
     */
    public function setDocumentTypeAccepted(SessionCheck $documentTypeAccepted): self
    {
        $this->initialized['documentTypeAccepted'] = true;
        $this->documentTypeAccepted = $documentTypeAccepted;
        return $this;
    }
    /**
     * An issuing country check.
     *
     * @return IssuingCountryCheck
     */
    public function getIssuingCountryAccepted(): IssuingCountryCheck
    {
        return $this->issuingCountryAccepted;
    }
    /**
     * An issuing country check.
     *
     * @param IssuingCountryCheck $issuingCountryAccepted
     *
     * @return self
     */
    public function setIssuingCountryAccepted(IssuingCountryCheck $issuingCountryAccepted): self
    {
        $this->initialized['issuingCountryAccepted'] = true;
        $this->issuingCountryAccepted = $issuingCountryAccepted;
        return $this;
    }
    /**
     * One check's result.
     *
     * @return SessionCheck
     */
    public function getFacePresent(): SessionCheck
    {
        return $this->facePresent;
    }
    /**
     * One check's result.
     *
     * @param SessionCheck $facePresent
     *
     * @return self
     */
    public function setFacePresent(SessionCheck $facePresent): self
    {
        $this->initialized['facePresent'] = true;
        $this->facePresent = $facePresent;
        return $this;
    }
    /**
     * A check that the document is the type it claims to be.
     *
     * @return DocumentRecognisedCheck
     */
    public function getDocumentRecognised(): DocumentRecognisedCheck
    {
        return $this->documentRecognised;
    }
    /**
     * A check that the document is the type it claims to be.
     *
     * @param DocumentRecognisedCheck $documentRecognised
     *
     * @return self
     */
    public function setDocumentRecognised(DocumentRecognisedCheck $documentRecognised): self
    {
        $this->initialized['documentRecognised'] = true;
        $this->documentRecognised = $documentRecognised;
        return $this;
    }
    /**
     * One check's result.
     *
     * @return SessionCheck
     */
    public function getDatesValid(): SessionCheck
    {
        return $this->datesValid;
    }
    /**
     * One check's result.
     *
     * @param SessionCheck $datesValid
     *
     * @return self
     */
    public function setDatesValid(SessionCheck $datesValid): self
    {
        $this->initialized['datesValid'] = true;
        $this->datesValid = $datesValid;
        return $this;
    }
    /**
     * A check that the document isn't a specimen.
     *
     * @return NotSampleCheck
     */
    public function getNotSample(): NotSampleCheck
    {
        return $this->notSample;
    }
    /**
     * A check that the document isn't a specimen.
     *
     * @param NotSampleCheck $notSample
     *
     * @return self
     */
    public function setNotSample(NotSampleCheck $notSample): self
    {
        $this->initialized['notSample'] = true;
        $this->notSample = $notSample;
        return $this;
    }
    /**
     * A check that the document wasn't tampered with.
     *
     * @return NotTamperedCheck
     */
    public function getNotTampered(): NotTamperedCheck
    {
        return $this->notTampered;
    }
    /**
     * A check that the document wasn't tampered with.
     *
     * @param NotTamperedCheck $notTampered
     *
     * @return self
     */
    public function setNotTampered(NotTamperedCheck $notTampered): self
    {
        $this->initialized['notTampered'] = true;
        $this->notTampered = $notTampered;
        return $this;
    }
    /**
     * An expiry check.
     *
     * @return NotExpiredCheck
     */
    public function getNotExpired(): NotExpiredCheck
    {
        return $this->notExpired;
    }
    /**
     * An expiry check.
     *
     * @param NotExpiredCheck $notExpired
     *
     * @return self
     */
    public function setNotExpired(NotExpiredCheck $notExpired): self
    {
        $this->initialized['notExpired'] = true;
        $this->notExpired = $notExpired;
        return $this;
    }
    /**
     * A name check. `reason` is left out when the state says it all.
     *
     * @return NameMatchCheck
     */
    public function getNameMatch(): NameMatchCheck
    {
        return $this->nameMatch;
    }
    /**
     * A name check. `reason` is left out when the state says it all.
     *
     * @param NameMatchCheck $nameMatch
     *
     * @return self
     */
    public function setNameMatch(NameMatchCheck $nameMatch): self
    {
        $this->initialized['nameMatch'] = true;
        $this->nameMatch = $nameMatch;
        return $this;
    }
    /**
     * One check's result.
     *
     * @return SessionCheck
     */
    public function getDateOfBirthMatch(): SessionCheck
    {
        return $this->dateOfBirthMatch;
    }
    /**
     * One check's result.
     *
     * @param SessionCheck $dateOfBirthMatch
     *
     * @return self
     */
    public function setDateOfBirthMatch(SessionCheck $dateOfBirthMatch): self
    {
        $this->initialized['dateOfBirthMatch'] = true;
        $this->dateOfBirthMatch = $dateOfBirthMatch;
        return $this;
    }
    /**
     * One check's result.
     *
     * @return SessionCheck
     */
    public function getMrzMatch(): SessionCheck
    {
        return $this->mrzMatch;
    }
    /**
     * One check's result.
     *
     * @param SessionCheck $mrzMatch
     *
     * @return self
     */
    public function setMrzMatch(SessionCheck $mrzMatch): self
    {
        $this->initialized['mrzMatch'] = true;
        $this->mrzMatch = $mrzMatch;
        return $this;
    }
    /**
     * One check's result.
     *
     * @return SessionCheck
     */
    public function getMrzFormatValid(): SessionCheck
    {
        return $this->mrzFormatValid;
    }
    /**
     * One check's result.
     *
     * @param SessionCheck $mrzFormatValid
     *
     * @return self
     */
    public function setMrzFormatValid(SessionCheck $mrzFormatValid): self
    {
        $this->initialized['mrzFormatValid'] = true;
        $this->mrzFormatValid = $mrzFormatValid;
        return $this;
    }
    /**
     * One check's result.
     *
     * @return SessionCheck
     */
    public function getPhotoStripVisible(): SessionCheck
    {
        return $this->photoStripVisible;
    }
    /**
     * One check's result.
     *
     * @param SessionCheck $photoStripVisible
     *
     * @return self
     */
    public function setPhotoStripVisible(SessionCheck $photoStripVisible): self
    {
        $this->initialized['photoStripVisible'] = true;
        $this->photoStripVisible = $photoStripVisible;
        return $this;
    }
    /**
     * A check of the document's security features.
     *
     * @return SecurityFeaturesCheck
     */
    public function getSecurityFeaturesPresent(): SecurityFeaturesCheck
    {
        return $this->securityFeaturesPresent;
    }
    /**
     * A check of the document's security features.
     *
     * @param SecurityFeaturesCheck $securityFeaturesPresent
     *
     * @return self
     */
    public function setSecurityFeaturesPresent(SecurityFeaturesCheck $securityFeaturesPresent): self
    {
        $this->initialized['securityFeaturesPresent'] = true;
        $this->securityFeaturesPresent = $securityFeaturesPresent;
        return $this;
    }
    /**
     * One check's result.
     *
     * @return SessionCheck
     */
    public function getDocumentNumberValid(): SessionCheck
    {
        return $this->documentNumberValid;
    }
    /**
     * One check's result.
     *
     * @param SessionCheck $documentNumberValid
     *
     * @return self
     */
    public function setDocumentNumberValid(SessionCheck $documentNumberValid): self
    {
        $this->initialized['documentNumberValid'] = true;
        $this->documentNumberValid = $documentNumberValid;
        return $this;
    }
    /**
     * A check against the issuer's record.
     *
     * @return IssuerRecordCheck
     */
    public function getIssuerRecordMatch(): IssuerRecordCheck
    {
        return $this->issuerRecordMatch;
    }
    /**
     * A check against the issuer's record.
     *
     * @param IssuerRecordCheck $issuerRecordMatch
     *
     * @return self
     */
    public function setIssuerRecordMatch(IssuerRecordCheck $issuerRecordMatch): self
    {
        $this->initialized['issuerRecordMatch'] = true;
        $this->issuerRecordMatch = $issuerRecordMatch;
        return $this;
    }
    /**
     * One check's result.
     *
     * @return SessionCheck
     */
    public function getOver18(): SessionCheck
    {
        return $this->over18;
    }
    /**
     * One check's result.
     *
     * @param SessionCheck $over18
     *
     * @return self
     */
    public function setOver18(SessionCheck $over18): self
    {
        $this->initialized['over18'] = true;
        $this->over18 = $over18;
        return $this;
    }
    /**
     * One check's result.
     *
     * @return SessionCheck
     */
    public function getNotThePerson(): SessionCheck
    {
        return $this->notThePerson;
    }
    /**
     * One check's result.
     *
     * @param SessionCheck $notThePerson
     *
     * @return self
     */
    public function setNotThePerson(SessionCheck $notThePerson): self
    {
        $this->initialized['notThePerson'] = true;
        $this->notThePerson = $notThePerson;
        return $this;
    }
}