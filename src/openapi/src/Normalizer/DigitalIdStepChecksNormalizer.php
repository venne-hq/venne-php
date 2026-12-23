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
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Venne\OpenAPI\Model\DigitalIdStepChecks::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('fields_complete', $data)) {
            $object->fieldsComplete = $this->denormalizer->denormalize($data['fields_complete'], \Venne\OpenAPI\Model\SessionCheck::class, 'json', $context);
        }
        if (\array_key_exists('record_found', $data)) {
            $object->recordFound = $this->denormalizer->denormalize($data['record_found'], \Venne\OpenAPI\Model\RecordFoundCheck::class, 'json', $context);
        }
        if (\array_key_exists('valid_from_reached', $data)) {
            $object->validFromReached = $this->denormalizer->denormalize($data['valid_from_reached'], \Venne\OpenAPI\Model\ValidFromCheck::class, 'json', $context);
        }
        if (\array_key_exists('not_expired', $data)) {
            $object->notExpired = $this->denormalizer->denormalize($data['not_expired'], \Venne\OpenAPI\Model\NotExpiredCheck::class, 'json', $context);
        }
        if (\array_key_exists('name_match', $data)) {
            $object->nameMatch = $this->denormalizer->denormalize($data['name_match'], \Venne\OpenAPI\Model\NameMatchCheck::class, 'json', $context);
        }
        if (\array_key_exists('date_of_birth_match', $data)) {
            $object->dateOfBirthMatch = $this->denormalizer->denormalize($data['date_of_birth_match'], \Venne\OpenAPI\Model\SessionCheck::class, 'json', $context);
        }
        if (\array_key_exists('face_match', $data)) {
            $object->faceMatch = $this->denormalizer->denormalize($data['face_match'], \Venne\OpenAPI\Model\SessionCheck::class, 'json', $context);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('fieldsComplete', get_object_vars($data)) && null !== ($data->fieldsComplete ?? null)) {
            $normalized = $this->normalizer->normalize($data->fieldsComplete, 'json', $context);
            $dataArray['fields_complete'] = \is_iterable($normalized) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('recordFound', get_object_vars($data)) && null !== ($data->recordFound ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->recordFound, 'json', $context);
            $dataArray['record_found'] = \is_iterable($normalized_1) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('validFromReached', get_object_vars($data)) && null !== ($data->validFromReached ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->validFromReached, 'json', $context);
            $dataArray['valid_from_reached'] = \is_iterable($normalized_2) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('notExpired', get_object_vars($data)) && null !== ($data->notExpired ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->notExpired, 'json', $context);
            $dataArray['not_expired'] = \is_iterable($normalized_3) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        if (array_key_exists('nameMatch', get_object_vars($data)) && null !== ($data->nameMatch ?? null)) {
            $normalized_4 = $this->normalizer->normalize($data->nameMatch, 'json', $context);
            $dataArray['name_match'] = \is_iterable($normalized_4) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_4) : $normalized_4;
        }
        if (array_key_exists('dateOfBirthMatch', get_object_vars($data)) && null !== ($data->dateOfBirthMatch ?? null)) {
            $normalized_5 = $this->normalizer->normalize($data->dateOfBirthMatch, 'json', $context);
            $dataArray['date_of_birth_match'] = \is_iterable($normalized_5) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_5) : $normalized_5;
        }
        if (array_key_exists('faceMatch', get_object_vars($data)) && null !== ($data->faceMatch ?? null)) {
            $normalized_6 = $this->normalizer->normalize($data->faceMatch, 'json', $context);
            $dataArray['face_match'] = \is_iterable($normalized_6) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_6) : $normalized_6;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Venne\OpenAPI\Model\DigitalIdStepChecks::class => false];
    }
}