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
class AccountMonitoringNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Venne\OpenAPI\Model\AccountMonitoring::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Venne\OpenAPI\Model\AccountMonitoring::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Venne\OpenAPI\Model\AccountMonitoring();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Venne\OpenAPI\Model\AccountMonitoring::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('enabled', $data) && \is_int($data['enabled'])) {
            $data['enabled'] = (bool) $data['enabled'];
        }
        if (\array_key_exists('enabled', $data)) {
            $object->enabled = $data['enabled'];
        }
        if (\array_key_exists('enabled_at', $data) && $data['enabled_at'] !== null) {
            $object->enabledAt = $data['enabled_at'];
        }
        elseif (\array_key_exists('enabled_at', $data)) {
            $object->enabledAt = null;
        }
        if (\array_key_exists('pending_details', $data) && $data['pending_details'] !== null) {
            $values = [];
            foreach ($data['pending_details'] as $value) {
                $values[] = $value;
            }
            $object->pendingDetails = $values;
        }
        elseif (\array_key_exists('pending_details', $data)) {
            $object->pendingDetails = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('enabled', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\AccountMonitoring::class, 'enabled');
        }
        $dataArray['enabled'] = $data->enabled;
        if (!array_key_exists('enabledAt', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\AccountMonitoring::class, 'enabledAt');
        }
        $dataArray['enabled_at'] = $data->enabledAt;
        if (!array_key_exists('pendingDetails', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\AccountMonitoring::class, 'pendingDetails');
        }
        $values = null;
        if (null !== $data->pendingDetails) {
            $values = [];
            foreach ($data->pendingDetails as $value) {
                $values[] = $value;
            }
        }
        $dataArray['pending_details'] = $values;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Venne\OpenAPI\Model\AccountMonitoring::class => false];
    }
}