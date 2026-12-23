<?php

namespace Venne\OpenAPI\Model;

class SupportingDocumentChecks
{
    /**
     * A check that a document's fields were read.
     *
     * @var DocumentFieldsCheck
     */
    public DocumentFieldsCheck $fieldsComplete;
    /**
     * One check's result.
     *
     * @var SessionCheck
     */
    public SessionCheck $documentTypeAccepted;
    /**
     * One check's result.
     *
     * @var SessionCheck
     */
    public SessionCheck $issuedRecently;
    /**
     * One check's result.
     *
     * @var SessionCheck
     */
    public SessionCheck $notDuplicate;
    /**
     * One check's result.
     *
     * @var SessionCheck
     */
    public SessionCheck $notACopy;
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
    public SessionCheck $addressMatch;
}