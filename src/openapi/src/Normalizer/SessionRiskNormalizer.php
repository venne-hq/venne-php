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
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('fraud_signals', $data)) {
            $values = [];
            foreach ($data['fraud_signals'] as $value) {
                $values[] = $value;
            }
            $object->setFraudSignals($values);
        }
        if (\array_key_exists('trust_signals', $data)) {
            $values_1 = [];
            foreach ($data['trust_signals'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->setTrustSignals($values_1);
        }
        if (\array_key_exists('aml', $data) && $data['aml'] !== null) {
            $object->setAml($this->denormalizer->denormalize($data['aml'], \Venne\OpenAPI\Model\SessionRiskAml::class, 'json', $context));
        }
        elseif (\array_key_exists('aml', $data) && $data['aml'] === null) {
            $object->setAml(null);
        }
        if (\array_key_exists('online_footprint', $data) && $data['online_footprint'] !== null) {
            $object->setOnlineFootprint($this->denormalizer->denormalize($data['online_footprint'], \Venne\OpenAPI\Model\SessionRiskOnlineFootprint::class, 'json', $context));
        }
        elseif (\array_key_exists('online_footprint', $data) && $data['online_footprint'] === null) {
            $object->setOnlineFootprint(null);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $values = [];
        foreach ($data->getFraudSignals() as $value) {
            $values[] = $value;
        }
        $dataArray['fraud_signals'] = $values;
        $values_1 = [];
        foreach ($data->getTrustSignals() as $value_1) {
            $values_1[] = $value_1;
        }
        $dataArray['trust_signals'] = $values_1;
        $dataArray['aml'] = $data->getAml() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getAml(), 'json', $context));
        $dataArray['online_footprint'] = $data->getOnlineFootprint() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getOnlineFootprint(), 'json', $context));
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Venne\OpenAPI\Model\SessionRisk::class => false];
    }
}