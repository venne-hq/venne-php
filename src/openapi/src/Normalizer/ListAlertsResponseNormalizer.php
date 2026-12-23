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
class ListAlertsResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Venne\OpenAPI\Model\ListAlertsResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Venne\OpenAPI\Model\ListAlertsResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Venne\OpenAPI\Model\ListAlertsResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Venne\OpenAPI\Model\ListAlertsResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
                $value_1 = $value;
                if ((is_array($value) and \array_key_exists('id', $value) and (\array_key_exists('source', $value) and $value['source'] == 'AML') and (\array_key_exists('status', $value) and ($value['status'] == 'NEW' or $value['status'] == 'REVIEWED')) and \array_key_exists('account_id', $value) and \array_key_exists('matches', $value) and \array_key_exists('created_at', $value) and \array_key_exists('reviewed_at', $value)) && ($value['source'] ?? null) === 'AML') {
                    $value_1 = $this->denormalizer->denormalize($value, \Venne\OpenAPI\Model\AmlAlertResponse::class, 'json', $context);
                } elseif ((is_array($value) and \array_key_exists('id', $value) and (\array_key_exists('source', $value) and $value['source'] == 'FRAUD') and (\array_key_exists('status', $value) and ($value['status'] == 'NEW' or $value['status'] == 'REVIEWED')) and \array_key_exists('account_id', $value) and \array_key_exists('matched_on', $value) and \array_key_exists('created_at', $value) and \array_key_exists('reviewed_at', $value)) && ($value['source'] ?? null) === 'FRAUD') {
                    $value_1 = $this->denormalizer->denormalize($value, \Venne\OpenAPI\Model\FraudAlertResponse::class, 'json', $context);
                }
                $values[] = $value_1;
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
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\ListAlertsResponse::class, 'data');
        }
        $values = null;
        if (null !== $data->data) {
            $values = [];
            foreach ($data->data as $value) {
                $value_1 = $value;
                if (is_object($value)) {
                    $normalized = $this->normalizer->normalize($value, 'json', $context);
                    $value_1 = \is_iterable($normalized) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized) : $normalized;
                } elseif (is_object($value)) {
                    $normalized_1 = $this->normalizer->normalize($value, 'json', $context);
                    $value_1 = \is_iterable($normalized_1) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_1) : $normalized_1;
                }
                $values[] = $value_1;
            }
        }
        $dataArray['data'] = $values;
        if (!array_key_exists('hasMore', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\ListAlertsResponse::class, 'hasMore');
        }
        $dataArray['has_more'] = $data->hasMore;
        if (!array_key_exists('nextCursor', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\ListAlertsResponse::class, 'nextCursor');
        }
        $dataArray['next_cursor'] = $data->nextCursor;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Venne\OpenAPI\Model\ListAlertsResponse::class => false];
    }
}