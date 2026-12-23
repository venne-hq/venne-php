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
class RefereeStepRefereeNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Venne\OpenAPI\Model\RefereeStepReferee::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Venne\OpenAPI\Model\RefereeStepReferee::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Venne\OpenAPI\Model\RefereeStepReferee();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('status', $data)) {
            $object->setStatus($data['status']);
            unset($data['status']);
        }
        if (\array_key_exists('requested_details', $data)) {
            $object->setRequestedDetails($this->denormalizer->denormalize($data['requested_details'], \Venne\OpenAPI\Model\SessionPersonDetails::class, 'json', $context));
            unset($data['requested_details']);
        }
        if (\array_key_exists('verified_outputs', $data)) {
            $object->setVerifiedOutputs($this->denormalizer->denormalize($data['verified_outputs'], \Venne\OpenAPI\Model\SessionPersonDetails::class, 'json', $context));
            unset($data['verified_outputs']);
        }
        if (\array_key_exists('checks', $data)) {
            $object->setChecks($this->denormalizer->denormalize($data['checks'], \Venne\OpenAPI\Model\RefereeSessionChecks::class, 'json', $context));
            unset($data['checks']);
        }
        if (\array_key_exists('risk', $data)) {
            $object->setRisk($this->denormalizer->denormalize($data['risk'], \Venne\OpenAPI\Model\SessionRisk::class, 'json', $context));
            unset($data['risk']);
        }
        foreach ($data as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['status'] = $data->getStatus();
        $dataArray['requested_details'] = $data->getRequestedDetails() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getRequestedDetails(), 'json', $context));
        $dataArray['verified_outputs'] = $data->getVerifiedOutputs() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getVerifiedOutputs(), 'json', $context));
        $dataArray['checks'] = $data->getChecks() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getChecks(), 'json', $context));
        $dataArray['risk'] = $data->getRisk() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getRisk(), 'json', $context));
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Venne\OpenAPI\Model\RefereeStepReferee::class => false];
    }
}