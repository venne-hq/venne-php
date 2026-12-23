<?php

namespace Venne\OpenAPI\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Venne\OpenAPI\Runtime\Normalizer\CheckArray;
use Venne\OpenAPI\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class OfficialRecordsReportChecksNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Venne\OpenAPI\Model\OfficialRecordsReportChecks::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Venne\OpenAPI\Model\OfficialRecordsReportChecks::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Venne\OpenAPI\Model\OfficialRecordsReportChecks();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('RESIDENCY_MATCH', $data)) {
            $object->setRESIDENCYMATCH($this->denormalizer->denormalize($data['RESIDENCY_MATCH'], \Venne\OpenAPI\Model\CheckResult::class, 'json', $context));
            unset($data['RESIDENCY_MATCH']);
        }
        if (\array_key_exists('IDENTITY_MATCH', $data)) {
            $object->setIDENTITYMATCH($this->denormalizer->denormalize($data['IDENTITY_MATCH'], \Venne\OpenAPI\Model\CheckResult::class, 'json', $context));
            unset($data['IDENTITY_MATCH']);
        }
        foreach ($data as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['RESIDENCY_MATCH'] = $data->getRESIDENCYMATCH() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getRESIDENCYMATCH(), 'json', $context));
        $dataArray['IDENTITY_MATCH'] = $data->getIDENTITYMATCH() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getIDENTITYMATCH(), 'json', $context));
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Venne\OpenAPI\Model\OfficialRecordsReportChecks::class => false];
    }
}