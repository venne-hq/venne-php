<?php

namespace Venne\OpenAPI\Model;

class SupportingDocumentChecks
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
     * A check that a document's fields were read.
     *
     * @var DocumentFieldsCheck
     */
    protected $fieldsComplete;
    /**
     * One check's result.
     *
     * @var SessionCheck
     */
    protected $documentTypeAccepted;
    /**
     * One check's result.
     *
     * @var SessionCheck
     */
    protected $issuedRecently;
    /**
     * One check's result.
     *
     * @var SessionCheck
     */
    protected $notDuplicate;
    /**
     * One check's result.
     *
     * @var SessionCheck
     */
    protected $notACopy;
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
    protected $addressMatch;
    /**
     * A check that a document's fields were read.
     *
     * @return DocumentFieldsCheck
     */
    public function getFieldsComplete(): DocumentFieldsCheck
    {
        return $this->fieldsComplete;
    }
    /**
     * A check that a document's fields were read.
     *
     * @param DocumentFieldsCheck $fieldsComplete
     *
     * @return self
     */
    public function setFieldsComplete(DocumentFieldsCheck $fieldsComplete): self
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
     * One check's result.
     *
     * @return SessionCheck
     */
    public function getIssuedRecently(): SessionCheck
    {
        return $this->issuedRecently;
    }
    /**
     * One check's result.
     *
     * @param SessionCheck $issuedRecently
     *
     * @return self
     */
    public function setIssuedRecently(SessionCheck $issuedRecently): self
    {
        $this->initialized['issuedRecently'] = true;
        $this->issuedRecently = $issuedRecently;
        return $this;
    }
    /**
     * One check's result.
     *
     * @return SessionCheck
     */
    public function getNotDuplicate(): SessionCheck
    {
        return $this->notDuplicate;
    }
    /**
     * One check's result.
     *
     * @param SessionCheck $notDuplicate
     *
     * @return self
     */
    public function setNotDuplicate(SessionCheck $notDuplicate): self
    {
        $this->initialized['notDuplicate'] = true;
        $this->notDuplicate = $notDuplicate;
        return $this;
    }
    /**
     * One check's result.
     *
     * @return SessionCheck
     */
    public function getNotACopy(): SessionCheck
    {
        return $this->notACopy;
    }
    /**
     * One check's result.
     *
     * @param SessionCheck $notACopy
     *
     * @return self
     */
    public function setNotACopy(SessionCheck $notACopy): self
    {
        $this->initialized['notACopy'] = true;
        $this->notACopy = $notACopy;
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
    public function getAddressMatch(): SessionCheck
    {
        return $this->addressMatch;
    }
    /**
     * One check's result.
     *
     * @param SessionCheck $addressMatch
     *
     * @return self
     */
    public function setAddressMatch(SessionCheck $addressMatch): self
    {
        $this->initialized['addressMatch'] = true;
        $this->addressMatch = $addressMatch;
        return $this;
    }
}