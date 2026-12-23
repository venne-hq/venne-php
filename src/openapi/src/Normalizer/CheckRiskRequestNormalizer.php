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
class CheckRiskRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Venne\OpenAPI\Model\CheckRiskRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Venne\OpenAPI\Model\CheckRiskRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Venne\OpenAPI\Model\CheckRiskRequest();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('account_id', $data)) {
            $object->setAccountId($data['account_id']);
        }
        if (\array_key_exists('reference_id', $data)) {
            $object->setReferenceId($data['reference_id']);
        }
        if (\array_key_exists('first_name', $data)) {
            $object->setFirstName($data['first_name']);
        }
        if (\array_key_exists('last_name', $data)) {
            $object->setLastName($data['last_name']);
        }
        if (\array_key_exists('date_of_birth', $data)) {
            $object->setDateOfBirth($data['date_of_birth']);
        }
        if (\array_key_exists('email', $data)) {
            $object->setEmail($data['email']);
        }
        if (\array_key_exists('phone', $data)) {
            $object->setPhone($data['phone']);
        }
        if (\array_key_exists('address', $data)) {
            $object->setAddress($this->denormalizer->denormalize($data['address'], \Venne\OpenAPI\Model\AddressParams::class, 'json', $context));
        }
        if (\array_key_exists('face_scan_id', $data)) {
            $object->setFaceScanId($data['face_scan_id']);
        }
        if (\array_key_exists('monitoring', $data)) {
            $object->setMonitoring($this->denormalizer->denormalize($data['monitoring'], \Venne\OpenAPI\Model\MonitoringParams::class, 'json', $context));
        }
        if (\array_key_exists('enrichments', $data)) {
            $values = [];
            foreach ($data['enrichments'] as $value) {
                $values[] = $value;
            }
            $object->setEnrichments($values);
        }
        if (\array_key_exists('thresholds', $data)) {
            $object->setThresholds($this->denormalizer->denormalize($data['thresholds'], \Venne\OpenAPI\Model\ThresholdParams::class, 'json', $context));
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if ($data->isInitialized('accountId') && null !== $data->getAccountId()) {
            $dataArray['account_id'] = $data->getAccountId();
        }
        if ($data->isInitialized('referenceId') && null !== $data->getReferenceId()) {
            $dataArray['reference_id'] = $data->getReferenceId();
        }
        if ($data->isInitialized('firstName') && null !== $data->getFirstName()) {
            $dataArray['first_name'] = $data->getFirstName();
        }
        if ($data->isInitialized('lastName') && null !== $data->getLastName()) {
            $dataArray['last_name'] = $data->getLastName();
        }
        if ($data->isInitialized('dateOfBirth') && null !== $data->getDateOfBirth()) {
            $dataArray['date_of_birth'] = $data->getDateOfBirth();
        }
        if ($data->isInitialized('email') && null !== $data->getEmail()) {
            $dataArray['email'] = $data->getEmail();
        }
        if ($data->isInitialized('phone') && null !== $data->getPhone()) {
            $dataArray['phone'] = $data->getPhone();
        }
        if ($data->isInitialized('address') && null !== $data->getAddress()) {
            $dataArray['address'] = $data->getAddress() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getAddress(), 'json', $context));
        }
        if ($data->isInitialized('faceScanId') && null !== $data->getFaceScanId()) {
            $dataArray['face_scan_id'] = $data->getFaceScanId();
        }
        if ($data->isInitialized('monitoring') && null !== $data->getMonitoring()) {
            $dataArray['monitoring'] = $data->getMonitoring() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getMonitoring(), 'json', $context));
        }
        if ($data->isInitialized('enrichments') && null !== $data->getEnrichments()) {
            $values = [];
            foreach ($data->getEnrichments() as $value) {
                $values[] = $value;
            }
            $dataArray['enrichments'] = $values;
        }
        if ($data->isInitialized('thresholds') && null !== $data->getThresholds()) {
            $dataArray['thresholds'] = $data->getThresholds() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getThresholds(), 'json', $context));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Venne\OpenAPI\Model\CheckRiskRequest::class => false];
    }
}