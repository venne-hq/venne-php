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
class SessionRiskNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Venne\OpenAPI\Model\SessionRisk::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Venne\OpenAPI\Model\SessionRisk::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Venne\OpenAPI\Model\SessionRisk();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Venne\OpenAPI\Model\SessionRisk::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('fraud_signals', $data)) {
            $values = [];
            foreach ($data['fraud_signals'] as $value) {
                $values[] = $value;
            }
            $object->fraudSignals = $values;
        }
        if (\array_key_exists('trust_signals', $data)) {
            $values_1 = [];
            foreach ($data['trust_signals'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->trustSignals = $values_1;
        }
        if (\array_key_exists('aml', $data) && $data['aml'] !== null) {
            $object->aml = $this->denormalizer->denormalize($data['aml'], \Venne\OpenAPI\Model\SessionAmlReport::class, 'json', $context);
        }
        elseif (\array_key_exists('aml', $data)) {
            $object->aml = null;
        }
        if (\array_key_exists('online_footprint', $data) && $data['online_footprint'] !== null) {
            $object->onlineFootprint = $this->denormalizer->denormalize($data['online_footprint'], \Venne\OpenAPI\Model\SessionOnlineFootprintReport::class, 'json', $context);
        }
        elseif (\array_key_exists('online_footprint', $data)) {
            $object->onlineFootprint = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('fraudSignals', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\SessionRisk::class, 'fraudSignals');
        }
        $values = null;
        if (null !== $data->fraudSignals) {
            $values = [];
            foreach ($data->fraudSignals as $value) {
                $values[] = $value;
            }
        }
        $dataArray['fraud_signals'] = $values;
        if (!array_key_exists('trustSignals', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\SessionRisk::class, 'trustSignals');
        }
        $values_1 = null;
        if (null !== $data->trustSignals) {
            $values_1 = [];
            foreach ($data->trustSignals as $value_1) {
                $values_1[] = $value_1;
            }
        }
        $dataArray['trust_signals'] = $values_1;
        if (!array_key_exists('aml', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\SessionRisk::class, 'aml');
        }
        $normalized = $data->aml === null ? null : $this->normalizer->normalize($data->aml, 'json', $context);
        $dataArray['aml'] = \is_iterable($normalized) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized) : $normalized;
        if (!array_key_exists('onlineFootprint', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\SessionRisk::class, 'onlineFootprint');
        }
        $normalized_1 = $data->onlineFootprint === null ? null : $this->normalizer->normalize($data->onlineFootprint, 'json', $context);
        $dataArray['online_footprint'] = \is_iterable($normalized_1) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_1) : $normalized_1;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Venne\OpenAPI\Model\SessionRisk::class => false];
    }
}