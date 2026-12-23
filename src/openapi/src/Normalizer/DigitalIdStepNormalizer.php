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
class DigitalIdStepNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Venne\OpenAPI\Model\DigitalIdStep::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Venne\OpenAPI\Model\DigitalIdStep::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Venne\OpenAPI\Model\DigitalIdStep();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Venne\OpenAPI\Model\DigitalIdStep::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('type', $data)) {
            $object->type = $data['type'];
        }
        if (\array_key_exists('state', $data)) {
            $object->state = $data['state'];
        }
        if (\array_key_exists('submitted_at', $data)) {
            $object->submittedAt = $data['submitted_at'];
        }
        if (\array_key_exists('reason', $data)) {
            $object->reason = $data['reason'];
        }
        if (\array_key_exists('files', $data)) {
            $object->files = $this->denormalizer->denormalize($data['files'], \Venne\OpenAPI\Model\DigitalIdFiles::class, 'json', $context);
        }
        if (\array_key_exists('document', $data)) {
            $object->document = $this->denormalizer->denormalize($data['document'], \Venne\OpenAPI\Model\DigitalIdDocument::class, 'json', $context);
        }
        if (\array_key_exists('checks', $data)) {
            $object->checks = $this->denormalizer->denormalize($data['checks'], \Venne\OpenAPI\Model\DigitalIdStepChecks::class, 'json', $context);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('type', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\DigitalIdStep::class, 'type');
        }
        $dataArray['type'] = $data->type;
        if (!array_key_exists('state', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\DigitalIdStep::class, 'state');
        }
        $dataArray['state'] = $data->state;
        if (!array_key_exists('submittedAt', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\DigitalIdStep::class, 'submittedAt');
        }
        $dataArray['submitted_at'] = $data->submittedAt;
        if (array_key_exists('reason', get_object_vars($data)) && null !== ($data->reason ?? null)) {
            $dataArray['reason'] = $data->reason;
        }
        if (!array_key_exists('files', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\DigitalIdStep::class, 'files');
        }
        $normalized = $data->files === null ? null : $this->normalizer->normalize($data->files, 'json', $context);
        $dataArray['files'] = \is_iterable($normalized) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized) : $normalized;
        if (!array_key_exists('document', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\DigitalIdStep::class, 'document');
        }
        $normalized_1 = $data->document === null ? null : $this->normalizer->normalize($data->document, 'json', $context);
        $dataArray['document'] = \is_iterable($normalized_1) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_1) : $normalized_1;
        if (!array_key_exists('checks', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\DigitalIdStep::class, 'checks');
        }
        $normalized_2 = $data->checks === null ? null : $this->normalizer->normalize($data->checks, 'json', $context);
        $dataArray['checks'] = \is_iterable($normalized_2) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_2) : $normalized_2;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Venne\OpenAPI\Model\DigitalIdStep::class => false];
    }
}