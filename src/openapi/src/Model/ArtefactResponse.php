<?php

namespace Venne\OpenAPI\Model;

class ArtefactResponse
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
     * The ID of the artefact, prefixed with `art_`.
     *
     * @var string
     */
    protected $id;
    /**
     * | Value | Meaning |
     * |---|---|
     * | `FACE_SCAN` | A photo of the person's face, as a JPEG or PNG. It must show a face. You upload it. |
     * | `LOGO` | Your logo, as a JPEG or PNG, for the hosted page of a verification session. It's resized to fit 512 × 512 pixels. You upload it. |
     * | `DIGITAL_ID_DOCUMENT` | The document behind a digital ID, as a PDF. A verification returns it. |
     * | `DIGITAL_ID_PHOTO` | The person's photo from a digital ID. A verification returns it. |
     * | `EVIDENCE_DOCUMENT` | A photo ID image or document the person sent during a verification session. A verification returns it. |
     * | `LIVENESS_SCAN` | A still of the person's face, taken by the liveness check during a verification session. A verification returns it. |
     * | `VERIFICATION_REPORT` | A verification session's PDF report. A verification returns it. |
     *
     * @var string
     */
    protected $purpose;
    /**
     * The file's media type, such as `image/jpeg` or `application/pdf`.
     *
     * @var string
     */
    protected $mediaType;
    /**
     * The file's size, in bytes.
     *
     * @var float
     */
    protected $size;
    /**
     * A link to download the file, which works until `download_url_expires_at`. Only a file a verification returned has one. `null` for a file you uploaded.
     *
     * @var string|null
     */
    protected $downloadUrl;
    /**
     * Time at which the artefact was created, in ISO 8601.
     *
     * @var string
     */
    protected $createdAt;
    /**
     * Time at which `download_url` stops working, in ISO 8601. `null` when `download_url` is `null`.
     *
     * @var string|null
     */
    protected $downloadUrlExpiresAt;
    /**
     * Time at which the artefact will be deleted, in ISO 8601. `null` when you've added it to an account, which keeps it for as long as the account has it.
     *
     * @var string|null
     */
    protected $expiresAt;
    /**
     * The ID of the artefact, prefixed with `art_`.
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }
    /**
     * The ID of the artefact, prefixed with `art_`.
     *
     * @param string $id
     *
     * @return self
     */
    public function setId(string $id): self
    {
        $this->initialized['id'] = true;
        $this->id = $id;
        return $this;
    }
    /**
     * | Value | Meaning |
     * |---|---|
     * | `FACE_SCAN` | A photo of the person's face, as a JPEG or PNG. It must show a face. You upload it. |
     * | `LOGO` | Your logo, as a JPEG or PNG, for the hosted page of a verification session. It's resized to fit 512 × 512 pixels. You upload it. |
     * | `DIGITAL_ID_DOCUMENT` | The document behind a digital ID, as a PDF. A verification returns it. |
     * | `DIGITAL_ID_PHOTO` | The person's photo from a digital ID. A verification returns it. |
     * | `EVIDENCE_DOCUMENT` | A photo ID image or document the person sent during a verification session. A verification returns it. |
     * | `LIVENESS_SCAN` | A still of the person's face, taken by the liveness check during a verification session. A verification returns it. |
     * | `VERIFICATION_REPORT` | A verification session's PDF report. A verification returns it. |
     *
     * @return string
     */
    public function getPurpose(): string
    {
        return $this->purpose;
    }
    /**
    * | Value | Meaning |
    |---|---|
    | `FACE_SCAN` | A photo of the person's face, as a JPEG or PNG. It must show a face. You upload it. |
    | `LOGO` | Your logo, as a JPEG or PNG, for the hosted page of a verification session. It's resized to fit 512 × 512 pixels. You upload it. |
    | `DIGITAL_ID_DOCUMENT` | The document behind a digital ID, as a PDF. A verification returns it. |
    | `DIGITAL_ID_PHOTO` | The person's photo from a digital ID. A verification returns it. |
    | `EVIDENCE_DOCUMENT` | A photo ID image or document the person sent during a verification session. A verification returns it. |
    | `LIVENESS_SCAN` | A still of the person's face, taken by the liveness check during a verification session. A verification returns it. |
    | `VERIFICATION_REPORT` | A verification session's PDF report. A verification returns it. |
    *
    * @param string $purpose
    *
    * @return self
    */
    public function setPurpose(string $purpose): self
    {
        $this->initialized['purpose'] = true;
        $this->purpose = $purpose;
        return $this;
    }
    /**
     * The file's media type, such as `image/jpeg` or `application/pdf`.
     *
     * @return string
     */
    public function getMediaType(): string
    {
        return $this->mediaType;
    }
    /**
     * The file's media type, such as `image/jpeg` or `application/pdf`.
     *
     * @param string $mediaType
     *
     * @return self
     */
    public function setMediaType(string $mediaType): self
    {
        $this->initialized['mediaType'] = true;
        $this->mediaType = $mediaType;
        return $this;
    }
    /**
     * The file's size, in bytes.
     *
     * @return float
     */
    public function getSize(): float
    {
        return $this->size;
    }
    /**
     * The file's size, in bytes.
     *
     * @param float $size
     *
     * @return self
     */
    public function setSize(float $size): self
    {
        $this->initialized['size'] = true;
        $this->size = $size;
        return $this;
    }
    /**
     * A link to download the file, which works until `download_url_expires_at`. Only a file a verification returned has one. `null` for a file you uploaded.
     *
     * @return string|null
     */
    public function getDownloadUrl(): ?string
    {
        return $this->downloadUrl;
    }
    /**
     * A link to download the file, which works until `download_url_expires_at`. Only a file a verification returned has one. `null` for a file you uploaded.
     *
     * @param string|null $downloadUrl
     *
     * @return self
     */
    public function setDownloadUrl(?string $downloadUrl): self
    {
        $this->initialized['downloadUrl'] = true;
        $this->downloadUrl = $downloadUrl;
        return $this;
    }
    /**
     * Time at which the artefact was created, in ISO 8601.
     *
     * @return string
     */
    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }
    /**
     * Time at which the artefact was created, in ISO 8601.
     *
     * @param string $createdAt
     *
     * @return self
     */
    public function setCreatedAt(string $createdAt): self
    {
        $this->initialized['createdAt'] = true;
        $this->createdAt = $createdAt;
        return $this;
    }
    /**
     * Time at which `download_url` stops working, in ISO 8601. `null` when `download_url` is `null`.
     *
     * @return string|null
     */
    public function getDownloadUrlExpiresAt(): ?string
    {
        return $this->downloadUrlExpiresAt;
    }
    /**
     * Time at which `download_url` stops working, in ISO 8601. `null` when `download_url` is `null`.
     *
     * @param string|null $downloadUrlExpiresAt
     *
     * @return self
     */
    public function setDownloadUrlExpiresAt(?string $downloadUrlExpiresAt): self
    {
        $this->initialized['downloadUrlExpiresAt'] = true;
        $this->downloadUrlExpiresAt = $downloadUrlExpiresAt;
        return $this;
    }
    /**
     * Time at which the artefact will be deleted, in ISO 8601. `null` when you've added it to an account, which keeps it for as long as the account has it.
     *
     * @return string|null
     */
    public function getExpiresAt(): ?string
    {
        return $this->expiresAt;
    }
    /**
     * Time at which the artefact will be deleted, in ISO 8601. `null` when you've added it to an account, which keeps it for as long as the account has it.
     *
     * @param string|null $expiresAt
     *
     * @return self
     */
    public function setExpiresAt(?string $expiresAt): self
    {
        $this->initialized['expiresAt'] = true;
        $this->expiresAt = $expiresAt;
        return $this;
    }
}