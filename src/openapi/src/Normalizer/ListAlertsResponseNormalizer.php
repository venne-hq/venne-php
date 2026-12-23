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
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('has_more', $data) && \is_int($data['has_more'])) {
            $data['has_more'] = (bool) $data['has_more'];
        }
        if (\array_key_exists('data', $data)) {
            $values = [];
            foreach ($data['data'] as $value) {
                $value_1 = $value;
                if (is_array($value) and \array_key_exists('id', $value) and (\array_key_exists('source', $value) and $value['source'] == 'AML') and (\array_key_exists('status', $value) and ($value['status'] == 'NEW' or $value['status'] == 'REVIEWED')) and \array_key_exists('account_id', $value) and \array_key_exists('matches', $value) and \array_key_exists('created_at', $value) and \array_key_exists('reviewed_at', $value)) {
                    $value_1 = $this->denormalizer->denormalize($value, \Venne\OpenAPI\Model\AmlAlertResponse::class, 'json', $context);
                } elseif (is_array($value) and \array_key_exists('id', $value) and (\array_key_exists('source', $value) and $value['source'] == 'FRAUD') and (\array_key_exists('status', $value) and ($value['status'] == 'NEW' or $value['status'] == 'REVIEWED')) and \array_key_exists('account_id', $value) and \array_key_exists('matched_on', $value) and \array_key_exists('created_at', $value) and \array_key_exists('reviewed_at', $value)) {
                    $value_1 = $this->denormalizer->denormalize($value, \Venne\OpenAPI\Model\FraudAlertResponse::class, 'json', $context);
                }
                $values[] = $value_1;
            }
            $object->setData($values);
        }
        if (\array_key_exists('has_more', $data)) {
            $object->setHasMore($data['has_more']);
        }
        if (\array_key_exists('next_cursor', $data) && $data['next_cursor'] !== null) {
            $object->setNextCursor($data['next_cursor']);
        }
        elseif (\array_key_exists('next_cursor', $data) && $data['next_cursor'] === null) {
            $object->setNextCursor(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $values = [];
        foreach ($data->getData() as $value) {
            $value_1 = $value;
            if (is_object($value)) {
                $value_1 = $value === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($value, 'json', $context));
            } elseif (is_object($value)) {
                $value_1 = $value === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($value, 'json', $context));
            }
            $values[] = $value_1;
        }
        $dataArray['data'] = $values;
        $dataArray['has_more'] = $data->getHasMore();
        $dataArray['next_cursor'] = $data->getNextCursor();
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Venne\OpenAPI\Model\ListAlertsResponse::class => false];
    }
}