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
class AdverseMediaRiskReportNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Venne\OpenAPI\Model\AdverseMediaRiskReport::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Venne\OpenAPI\Model\AdverseMediaRiskReport::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Venne\OpenAPI\Model\AdverseMediaRiskReport();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Venne\OpenAPI\Model\AdverseMediaRiskReport::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('state', $data)) {
            $value = $data['state'];
            if (is_string($data['state'])) {
                $value = $data['state'];
            } elseif (is_string($data['state'])) {
                $value = $data['state'];
            }
            $object->state = $value;
        }
        if (\array_key_exists('articles', $data)) {
            $values = [];
            foreach ($data['articles'] as $value_1) {
                $values[] = $this->denormalizer->denormalize($value_1, \Venne\OpenAPI\Model\AdverseMediaRiskArticle::class, 'json', $context);
            }
            $object->articles = $values;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $value = $data->state;
        if (is_string($data->state)) {
            $value = $data->state;
        } elseif (is_string($data->state)) {
            $value = $data->state;
        }
        $dataArray['state'] = $value;
        if (!array_key_exists('articles', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\AdverseMediaRiskReport::class, 'articles');
        }
        $values = null;
        if (null !== $data->articles) {
            $values = [];
            foreach ($data->articles as $value_1) {
                $normalized = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized) : $normalized;
            }
        }
        $dataArray['articles'] = $values;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Venne\OpenAPI\Model\AdverseMediaRiskReport::class => false];
    }
}