<?php

namespace Venne\OpenAPI\Model;

use Venne\OpenAPI\Runtime\AdditionalAndPatternProperties;
use Venne\OpenAPI\Runtime\AdditionalPropertiesInterface;
class ArtefactsPostBody implements AdditionalPropertiesInterface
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
     * What the file is for.
     * 
     * | Value | Meaning |
     * |---|---|
     * | `FACE_SCAN` | A photo of the person's face, as a JPEG or PNG. It must show a face. |
     * | `LOGO` | Your logo for hosted verification sessions, as a JPEG or PNG. It's resized to fit 512 × 512 pixels. |
     *
     * @var string
     */
    protected $purpose;
    /**
     * The file to upload, up to 4 MB.
     *
     * @var string|resource|\Psr\Http\Message\StreamInterface
     */
    protected $file;
    /**
     * What the file is for.
     * 
     * | Value | Meaning |
     * |---|---|
     * | `FACE_SCAN` | A photo of the person's face, as a JPEG or PNG. It must show a face. |
     * | `LOGO` | Your logo for hosted verification sessions, as a JPEG or PNG. It's resized to fit 512 × 512 pixels. |
     *
     * @return string
     */
    public function getPurpose(): string
    {
        return $this->purpose;
    }
    /**
    * What the file is for.
    
    | Value | Meaning |
    |---|---|
    | `FACE_SCAN` | A photo of the person's face, as a JPEG or PNG. It must show a face. |
    | `LOGO` | Your logo for hosted verification sessions, as a JPEG or PNG. It's resized to fit 512 × 512 pixels. |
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
     * The file to upload, up to 4 MB.
     *
     * @return string|resource|\Psr\Http\Message\StreamInterface
     */
    public function getFile()
    {
        return $this->file;
    }
    /**
     * The file to upload, up to 4 MB.
     *
     * @param string|resource|\Psr\Http\Message\StreamInterface $file
     *
     * @return self
     */
    public function setFile($file): self
    {
        $this->initialized['file'] = true;
        $this->file = $file;
        return $this;
    }
    public function definedProperties(): array
    {
        return ['purpose' => ['purpose', 'getPurpose', 'setPurpose'], 'file' => ['file', 'getFile', 'setFile']];
    }
}