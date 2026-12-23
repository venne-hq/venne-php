<?php

namespace Venne\OpenAPI\Model;

class ArtefactResponse
{
    /**
     * The ID of the artefact, prefixed with `art_`.
     *
     * @var string
     */
    public string $id;
    /**
     * | Value | Meaning |
     * |---|---|
     * | `FACE_SCAN` | A photo of the person's face, as a JPEG or PNG. It must show a face. You upload it. |
     * | `LOGO` | Your logo, as a JPEG or PNG, for the hosted page of a verification session. It's resized to fit 512 × 512 pixels. You upload it. |
     * | `DIGITAL_ID_DOCUMENT` | The document behind a digital ID, as a PDF. A verification returns it. |
     * | `DIGITAL_ID_PHOTO` | The person's photo from a digital ID. A verification returns it. |
     * | `EVIDENCE_DOCUMENT` | A photo ID image or document the person sent during a verification session. A verification returns it. |
     * | `LIVENESS_SCAN` | A still of the person's face, taken by the liveness check during a verification session. Returned by a verification, and as an account's face. |
     * | `VERIFICATION_REPORT` | A verification session's PDF report. A verification returns it. |
     *
     * @var string
     */
    public string $purpose;
    /**
     * The file's media type, such as `image/jpeg` or `application/pdf`.
     *
     * @var string
     */
    public string $mediaType;
    /**
     * The file's size, in bytes.
     *
     * @var float
     */
    public float $size;
    /**
     * A link to download the file, which works until `download_url_expires_at`. Only a file a verification returned has one. `null` for a file you uploaded.
     *
     * @var string|null
     */
    public ?string $downloadUrl;
    /**
     * Time at which the artefact was created, in ISO 8601.
     *
     * @var string
     */
    public string $createdAt;
    /**
     * Time at which `download_url` stops working, in ISO 8601. `null` when `download_url` is `null`.
     *
     * @var string|null
     */
    public ?string $downloadUrlExpiresAt;
    /**
     * Time at which the artefact will be deleted, in ISO 8601. `null` when you've added it to an account, which keeps it for as long as the account has it.
     *
     * @var string|null
     */
    public ?string $expiresAt;
}