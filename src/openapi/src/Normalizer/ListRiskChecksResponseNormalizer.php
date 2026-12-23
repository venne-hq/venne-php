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
class ListRiskChecksResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Venne\OpenAPI\Model\ListRiskChecksResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Venne\OpenAPI\Model\ListRiskChecksResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Venne\OpenAPI\Model\ListRiskChecksResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Venne\OpenAPI\Model\ListRiskChecksResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('has_more', $data) && \is_int($data['has_more'])) {
            $data['has_more'] = (bool) $data['has_more'];
        }
        if (\array_key_exists('data', $data)) {
            $values = [];
            foreach ($data['data'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Venne\OpenAPI\Model\RiskCheckResponse::class, 'json', $context);
            }
            $object->data = $values;
        }
        if (\array_key_exists('has_more', $data)) {
            $object->hasMore = $data['has_more'];
        }
        if (\array_key_exists('next_cursor', $data) && $data['next_cursor'] !== null) {
            $object->nextCursor = $data['next_cursor'];
        }
        elseif (\array_key_exists('next_cursor', $data)) {
            $object->nextCursor = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('data', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\ListRiskChecksResponse::class, 'data');
        }
        $values = null;
        if (null !== $data->data) {
            $values = [];
            foreach ($data->data as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized) : $normalized;
            }
        }
        $dataArray['data'] = $values;
        if (!array_key_exists('hasMore', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\ListRiskChecksResponse::class, 'hasMore');
        }
        $dataArray['has_more'] = $data->hasMore;
        if (!array_key_exists('nextCursor', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\ListRiskChecksResponse::class, 'nextCursor');
        }
        $dataArray['next_cursor'] = $data->nextCursor;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Venne\OpenAPI\Model\ListRiskChecksResponse::class => false];
    }
}