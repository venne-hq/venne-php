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
class RiskCheckEnrichmentReportsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Venne\OpenAPI\Model\RiskCheckEnrichmentReports::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Venne\OpenAPI\Model\RiskCheckEnrichmentReports::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Venne\OpenAPI\Model\RiskCheckEnrichmentReports();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Venne\OpenAPI\Model\RiskCheckEnrichmentReports::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('official_records', $data)) {
            $object->officialRecords = $this->denormalizer->denormalize($data['official_records'], \Venne\OpenAPI\Model\RiskCheckOfficialRecordsReport::class, 'json', $context);
        }
        if (\array_key_exists('aml', $data)) {
            $object->aml = $this->denormalizer->denormalize($data['aml'], \Venne\OpenAPI\Model\RiskCheckAmlReport::class, 'json', $context);
        }
        if (\array_key_exists('adverse_media', $data)) {
            $object->adverseMedia = $this->denormalizer->denormalize($data['adverse_media'], \Venne\OpenAPI\Model\RiskCheckAdverseMediaReport::class, 'json', $context);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('officialRecords', get_object_vars($data)) && null !== ($data->officialRecords ?? null)) {
            $normalized = $this->normalizer->normalize($data->officialRecords, 'json', $context);
            $dataArray['official_records'] = \is_iterable($normalized) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('aml', get_object_vars($data)) && null !== ($data->aml ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->aml, 'json', $context);
            $dataArray['aml'] = \is_iterable($normalized_1) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('adverseMedia', get_object_vars($data)) && null !== ($data->adverseMedia ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->adverseMedia, 'json', $context);
            $dataArray['adverse_media'] = \is_iterable($normalized_2) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Venne\OpenAPI\Model\RiskCheckEnrichmentReports::class => false];
    }
}