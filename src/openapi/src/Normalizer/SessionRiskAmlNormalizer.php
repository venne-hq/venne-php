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
class SessionRiskAmlNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Venne\OpenAPI\Model\SessionRiskAml::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Venne\OpenAPI\Model\SessionRiskAml::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Venne\OpenAPI\Model\SessionRiskAml();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('threshold', $data) && \is_int($data['threshold'])) {
            $data['threshold'] = (float) $data['threshold'];
        }
        if (\array_key_exists('state', $data)) {
            $object->setState($data['state']);
            unset($data['state']);
        }
        if (\array_key_exists('threshold', $data) && $data['threshold'] !== null) {
            $object->setThreshold($data['threshold']);
            unset($data['threshold']);
        }
        elseif (\array_key_exists('threshold', $data) && $data['threshold'] === null) {
            $object->setThreshold(null);
            unset($data['threshold']);
        }
        if (\array_key_exists('matches', $data)) {
            $values = [];
            foreach ($data['matches'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Venne\OpenAPI\Model\SessionAmlMatch::class, 'json', $context);
            }
            $object->setMatches($values);
            unset($data['matches']);
        }
        if (\array_key_exists('checks', $data)) {
            $object->setChecks($this->denormalizer->denormalize($data['checks'], \Venne\OpenAPI\Model\SessionAmlChecks::class, 'json', $context));
            unset($data['checks']);
        }
        foreach ($data as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_1;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['state'] = $data->getState();
        $dataArray['threshold'] = $data->getThreshold();
        $values = [];
        foreach ($data->getMatches() as $value) {
            $values[] = $value === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($value, 'json', $context));
        }
        $dataArray['matches'] = $values;
        $dataArray['checks'] = $data->getChecks() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getChecks(), 'json', $context));
        foreach ($data->additionalPropertyEntries() as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Venne\OpenAPI\Model\SessionRiskAml::class => false];
    }
}