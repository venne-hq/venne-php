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
class RiskCheckResponseEnrichmentReportsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Venne\OpenAPI\Model\RiskCheckResponseEnrichmentReports::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Venne\OpenAPI\Model\RiskCheckResponseEnrichmentReports::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Venne\OpenAPI\Model\RiskCheckResponseEnrichmentReports();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('official_records', $data)) {
            $object->setOfficialRecords($this->denormalizer->denormalize($data['official_records'], \Venne\OpenAPI\Model\RiskCheckOfficialRecordsReport::class, 'json', $context));
            unset($data['official_records']);
        }
        if (\array_key_exists('aml', $data)) {
            $object->setAml($this->denormalizer->denormalize($data['aml'], \Venne\OpenAPI\Model\RiskCheckAmlReport::class, 'json', $context));
            unset($data['aml']);
        }
        if (\array_key_exists('adverse_media', $data)) {
            $object->setAdverseMedia($this->denormalizer->denormalize($data['adverse_media'], \Venne\OpenAPI\Model\RiskCheckAdverseMediaReport::class, 'json', $context));
            unset($data['adverse_media']);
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
        if ($data->isInitialized('officialRecords') && null !== $data->getOfficialRecords()) {
            $dataArray['official_records'] = $data->getOfficialRecords() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getOfficialRecords(), 'json', $context));
        }
        if ($data->isInitialized('aml') && null !== $data->getAml()) {
            $dataArray['aml'] = $data->getAml() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getAml(), 'json', $context));
        }
        if ($data->isInitialized('adverseMedia') && null !== $data->getAdverseMedia()) {
            $dataArray['adverse_media'] = $data->getAdverseMedia() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getAdverseMedia(), 'json', $context));
        }
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Venne\OpenAPI\Model\RiskCheckResponseEnrichmentReports::class => false];
    }
}