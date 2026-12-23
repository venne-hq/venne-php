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
class RefereeSessionNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Venne\OpenAPI\Model\RefereeSession::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Venne\OpenAPI\Model\RefereeSession::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Venne\OpenAPI\Model\RefereeSession();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Venne\OpenAPI\Model\RefereeSession::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('status', $data)) {
            $object->status = $data['status'];
        }
        if (\array_key_exists('requested_details', $data)) {
            $object->requestedDetails = $this->denormalizer->denormalize($data['requested_details'], \Venne\OpenAPI\Model\SessionPersonDetails::class, 'json', $context);
        }
        if (\array_key_exists('verified_outputs', $data)) {
            $object->verifiedOutputs = $this->denormalizer->denormalize($data['verified_outputs'], \Venne\OpenAPI\Model\SessionPersonDetails::class, 'json', $context);
        }
        if (\array_key_exists('checks', $data)) {
            $object->checks = $this->denormalizer->denormalize($data['checks'], \Venne\OpenAPI\Model\RefereeSessionChecks::class, 'json', $context);
        }
        if (\array_key_exists('risk', $data)) {
            $object->risk = $this->denormalizer->denormalize($data['risk'], \Venne\OpenAPI\Model\SessionRisk::class, 'json', $context);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('status', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\RefereeSession::class, 'status');
        }
        $dataArray['status'] = $data->status;
        if (!array_key_exists('requestedDetails', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\RefereeSession::class, 'requestedDetails');
        }
        $normalized = $data->requestedDetails === null ? null : $this->normalizer->normalize($data->requestedDetails, 'json', $context);
        $dataArray['requested_details'] = \is_iterable($normalized) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized) : $normalized;
        if (!array_key_exists('verifiedOutputs', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\RefereeSession::class, 'verifiedOutputs');
        }
        $normalized_1 = $data->verifiedOutputs === null ? null : $this->normalizer->normalize($data->verifiedOutputs, 'json', $context);
        $dataArray['verified_outputs'] = \is_iterable($normalized_1) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_1) : $normalized_1;
        if (!array_key_exists('checks', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\RefereeSession::class, 'checks');
        }
        $normalized_2 = $data->checks === null ? null : $this->normalizer->normalize($data->checks, 'json', $context);
        $dataArray['checks'] = \is_iterable($normalized_2) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_2) : $normalized_2;
        if (!array_key_exists('risk', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\RefereeSession::class, 'risk');
        }
        $normalized_3 = $data->risk === null ? null : $this->normalizer->normalize($data->risk, 'json', $context);
        $dataArray['risk'] = \is_iterable($normalized_3) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_3) : $normalized_3;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Venne\OpenAPI\Model\RefereeSession::class => false];
    }
}