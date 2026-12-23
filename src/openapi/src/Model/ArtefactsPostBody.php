<?php

namespace Venne\OpenAPI\Model;

use Venne\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Venne\OpenAPI\Runtime\AdditionalPropertiesInterface;
class ArtefactsPostBody implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * What the file is for.
     * 
     * | Value | Meaning |
     * |---|---|
     * | `FACE_SCAN` | A photo of the person's face, as a JPEG or PNG. It must show a face. |
     * | `LOGO` | Your logo for hosted verification sessions, as a JPEG or PNG. It's resized to fit 512 × 512 pixels. |
     *
     * @var string
     */
    public string $purpose;
    /**
     * The file to upload, up to 4 MB.
     *
     * @var string|resource|\Psr\Http\Message\StreamInterface
     */
    public $file;
    public function definedProperties(): array
    {
        return ['purpose' => 'purpose', 'file' => 'file'];
    }
}