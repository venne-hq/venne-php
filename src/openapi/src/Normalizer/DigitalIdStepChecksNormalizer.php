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
class DigitalIdStepChecksNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Venne\OpenAPI\Model\DigitalIdStepChecks::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Venne\OpenAPI\Model\DigitalIdStepChecks::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Venne\OpenAPI\Model\DigitalIdStepChecks();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('fields_complete', $data)) {
            $object->setFieldsComplete($this->denormalizer->denormalize($data['fields_complete'], \Venne\OpenAPI\Model\SessionCheck::class, 'json', $context));
        }
        if (\array_key_exists('record_found', $data)) {
            $object->setRecordFound($this->denormalizer->denormalize($data['record_found'], \Venne\OpenAPI\Model\RecordFoundCheck::class, 'json', $context));
        }
        if (\array_key_exists('valid_from_reached', $data)) {
            $object->setValidFromReached($this->denormalizer->denormalize($data['valid_from_reached'], \Venne\OpenAPI\Model\ValidFromCheck::class, 'json', $context));
        }
        if (\array_key_exists('not_expired', $data)) {
            $object->setNotExpired($this->denormalizer->denormalize($data['not_expired'], \Venne\OpenAPI\Model\NotExpiredCheck::class, 'json', $context));
        }
        if (\array_key_exists('name_match', $data)) {
            $object->setNameMatch($this->denormalizer->denormalize($data['name_match'], \Venne\OpenAPI\Model\NameMatchCheck::class, 'json', $context));
        }
        if (\array_key_exists('date_of_birth_match', $data)) {
            $object->setDateOfBirthMatch($this->denormalizer->denormalize($data['date_of_birth_match'], \Venne\OpenAPI\Model\SessionCheck::class, 'json', $context));
        }
        if (\array_key_exists('face_match', $data)) {
            $object->setFaceMatch($this->denormalizer->denormalize($data['face_match'], \Venne\OpenAPI\Model\SessionCheck::class, 'json', $context));
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if ($data->isInitialized('fieldsComplete') && null !== $data->getFieldsComplete()) {
            $dataArray['fields_complete'] = $data->getFieldsComplete() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getFieldsComplete(), 'json', $context));
        }
        if ($data->isInitialized('recordFound') && null !== $data->getRecordFound()) {
            $dataArray['record_found'] = $data->getRecordFound() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getRecordFound(), 'json', $context));
        }
        if ($data->isInitialized('validFromReached') && null !== $data->getValidFromReached()) {
            $dataArray['valid_from_reached'] = $data->getValidFromReached() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getValidFromReached(), 'json', $context));
        }
        if ($data->isInitialized('notExpired') && null !== $data->getNotExpired()) {
            $dataArray['not_expired'] = $data->getNotExpired() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getNotExpired(), 'json', $context));
        }
        if ($data->isInitialized('nameMatch') && null !== $data->getNameMatch()) {
            $dataArray['name_match'] = $data->getNameMatch() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getNameMatch(), 'json', $context));
        }
        if ($data->isInitialized('dateOfBirthMatch') && null !== $data->getDateOfBirthMatch()) {
            $dataArray['date_of_birth_match'] = $data->getDateOfBirthMatch() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getDateOfBirthMatch(), 'json', $context));
        }
        if ($data->isInitialized('faceMatch') && null !== $data->getFaceMatch()) {
            $dataArray['face_match'] = $data->getFaceMatch() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getFaceMatch(), 'json', $context));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Venne\OpenAPI\Model\DigitalIdStepChecks::class => false];
    }
}