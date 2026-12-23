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
class SessionAmlMatchNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Venne\OpenAPI\Model\SessionAmlMatch::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Venne\OpenAPI\Model\SessionAmlMatch::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Venne\OpenAPI\Model\SessionAmlMatch();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Venne\OpenAPI\Model\SessionAmlMatch::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('score', $data) && \is_int($data['score'])) {
            $data['score'] = (float) $data['score'];
        }
        if (\array_key_exists('id', $data)) {
            $object->id = $data['id'];
        }
        if (\array_key_exists('caption', $data)) {
            $object->caption = $data['caption'];
        }
        if (\array_key_exists('score', $data)) {
            $object->score = $data['score'];
        }
        if (\array_key_exists('datasets', $data)) {
            $values = [];
            foreach ($data['datasets'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Venne\OpenAPI\Model\SessionAmlDataset::class, 'json', $context);
            }
            $object->datasets = $values;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('id', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\SessionAmlMatch::class, 'id');
        }
        $dataArray['id'] = $data->id;
        if (!array_key_exists('caption', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\SessionAmlMatch::class, 'caption');
        }
        $dataArray['caption'] = $data->caption;
        if (!array_key_exists('score', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\SessionAmlMatch::class, 'score');
        }
        $dataArray['score'] = $data->score;
        if (!array_key_exists('datasets', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\SessionAmlMatch::class, 'datasets');
        }
        $values = null;
        if (null !== $data->datasets) {
            $values = [];
            foreach ($data->datasets as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized) : $normalized;
            }
        }
        $dataArray['datasets'] = $values;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Venne\OpenAPI\Model\SessionAmlMatch::class => false];
    }
}