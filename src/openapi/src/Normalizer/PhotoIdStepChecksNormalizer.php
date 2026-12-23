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
class PhotoIdStepChecksNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Venne\OpenAPI\Model\PhotoIdStepChecks::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Venne\OpenAPI\Model\PhotoIdStepChecks::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Venne\OpenAPI\Model\PhotoIdStepChecks();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Venne\OpenAPI\Model\PhotoIdStepChecks::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('document_type_accepted', $data)) {
            $object->documentTypeAccepted = $this->denormalizer->denormalize($data['document_type_accepted'], \Venne\OpenAPI\Model\SessionCheck::class, 'json', $context);
        }
        if (\array_key_exists('issuing_country_accepted', $data)) {
            $object->issuingCountryAccepted = $this->denormalizer->denormalize($data['issuing_country_accepted'], \Venne\OpenAPI\Model\IssuingCountryCheck::class, 'json', $context);
        }
        if (\array_key_exists('face_present', $data)) {
            $object->facePresent = $this->denormalizer->denormalize($data['face_present'], \Venne\OpenAPI\Model\SessionCheck::class, 'json', $context);
        }
        if (\array_key_exists('document_recognised', $data)) {
            $object->documentRecognised = $this->denormalizer->denormalize($data['document_recognised'], \Venne\OpenAPI\Model\DocumentRecognisedCheck::class, 'json', $context);
        }
        if (\array_key_exists('dates_valid', $data)) {
            $object->datesValid = $this->denormalizer->denormalize($data['dates_valid'], \Venne\OpenAPI\Model\SessionCheck::class, 'json', $context);
        }
        if (\array_key_exists('not_sample', $data)) {
            $object->notSample = $this->denormalizer->denormalize($data['not_sample'], \Venne\OpenAPI\Model\NotSampleCheck::class, 'json', $context);
        }
        if (\array_key_exists('not_tampered', $data)) {
            $object->notTampered = $this->denormalizer->denormalize($data['not_tampered'], \Venne\OpenAPI\Model\NotTamperedCheck::class, 'json', $context);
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
        if (\array_key_exists('mrz_match', $data)) {
            $object->mrzMatch = $this->denormalizer->denormalize($data['mrz_match'], \Venne\OpenAPI\Model\SessionCheck::class, 'json', $context);
        }
        if (\array_key_exists('mrz_format_valid', $data)) {
            $object->mrzFormatValid = $this->denormalizer->denormalize($data['mrz_format_valid'], \Venne\OpenAPI\Model\SessionCheck::class, 'json', $context);
        }
        if (\array_key_exists('photo_strip_visible', $data)) {
            $object->photoStripVisible = $this->denormalizer->denormalize($data['photo_strip_visible'], \Venne\OpenAPI\Model\SessionCheck::class, 'json', $context);
        }
        if (\array_key_exists('security_features_present', $data)) {
            $object->securityFeaturesPresent = $this->denormalizer->denormalize($data['security_features_present'], \Venne\OpenAPI\Model\SecurityFeaturesCheck::class, 'json', $context);
        }
        if (\array_key_exists('document_number_valid', $data)) {
            $object->documentNumberValid = $this->denormalizer->denormalize($data['document_number_valid'], \Venne\OpenAPI\Model\SessionCheck::class, 'json', $context);
        }
        if (\array_key_exists('issuer_record_match', $data)) {
            $object->issuerRecordMatch = $this->denormalizer->denormalize($data['issuer_record_match'], \Venne\OpenAPI\Model\IssuerRecordCheck::class, 'json', $context);
        }
        if (\array_key_exists('over_18', $data)) {
            $object->over18 = $this->denormalizer->denormalize($data['over_18'], \Venne\OpenAPI\Model\SessionCheck::class, 'json', $context);
        }
        if (\array_key_exists('not_the_person', $data)) {
            $object->notThePerson = $this->denormalizer->denormalize($data['not_the_person'], \Venne\OpenAPI\Model\SessionCheck::class, 'json', $context);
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
        if (array_key_exists('documentTypeAccepted', get_object_vars($data)) && null !== ($data->documentTypeAccepted ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->documentTypeAccepted, 'json', $context);
            $dataArray['document_type_accepted'] = \is_iterable($normalized_1) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('issuingCountryAccepted', get_object_vars($data)) && null !== ($data->issuingCountryAccepted ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->issuingCountryAccepted, 'json', $context);
            $dataArray['issuing_country_accepted'] = \is_iterable($normalized_2) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('facePresent', get_object_vars($data)) && null !== ($data->facePresent ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->facePresent, 'json', $context);
            $dataArray['face_present'] = \is_iterable($normalized_3) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        if (array_key_exists('documentRecognised', get_object_vars($data)) && null !== ($data->documentRecognised ?? null)) {
            $normalized_4 = $this->normalizer->normalize($data->documentRecognised, 'json', $context);
            $dataArray['document_recognised'] = \is_iterable($normalized_4) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_4) : $normalized_4;
        }
        if (array_key_exists('datesValid', get_object_vars($data)) && null !== ($data->datesValid ?? null)) {
            $normalized_5 = $this->normalizer->normalize($data->datesValid, 'json', $context);
            $dataArray['dates_valid'] = \is_iterable($normalized_5) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_5) : $normalized_5;
        }
        if (array_key_exists('notSample', get_object_vars($data)) && null !== ($data->notSample ?? null)) {
            $normalized_6 = $this->normalizer->normalize($data->notSample, 'json', $context);
            $dataArray['not_sample'] = \is_iterable($normalized_6) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_6) : $normalized_6;
        }
        if (array_key_exists('notTampered', get_object_vars($data)) && null !== ($data->notTampered ?? null)) {
            $normalized_7 = $this->normalizer->normalize($data->notTampered, 'json', $context);
            $dataArray['not_tampered'] = \is_iterable($normalized_7) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_7) : $normalized_7;
        }
        if (array_key_exists('notExpired', get_object_vars($data)) && null !== ($data->notExpired ?? null)) {
            $normalized_8 = $this->normalizer->normalize($data->notExpired, 'json', $context);
            $dataArray['not_expired'] = \is_iterable($normalized_8) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_8) : $normalized_8;
        }
        if (array_key_exists('nameMatch', get_object_vars($data)) && null !== ($data->nameMatch ?? null)) {
            $normalized_9 = $this->normalizer->normalize($data->nameMatch, 'json', $context);
            $dataArray['name_match'] = \is_iterable($normalized_9) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_9) : $normalized_9;
        }
        if (array_key_exists('dateOfBirthMatch', get_object_vars($data)) && null !== ($data->dateOfBirthMatch ?? null)) {
            $normalized_10 = $this->normalizer->normalize($data->dateOfBirthMatch, 'json', $context);
            $dataArray['date_of_birth_match'] = \is_iterable($normalized_10) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_10) : $normalized_10;
        }
        if (array_key_exists('mrzMatch', get_object_vars($data)) && null !== ($data->mrzMatch ?? null)) {
            $normalized_11 = $this->normalizer->normalize($data->mrzMatch, 'json', $context);
            $dataArray['mrz_match'] = \is_iterable($normalized_11) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_11) : $normalized_11;
        }
        if (array_key_exists('mrzFormatValid', get_object_vars($data)) && null !== ($data->mrzFormatValid ?? null)) {
            $normalized_12 = $this->normalizer->normalize($data->mrzFormatValid, 'json', $context);
            $dataArray['mrz_format_valid'] = \is_iterable($normalized_12) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_12) : $normalized_12;
        }
        if (array_key_exists('photoStripVisible', get_object_vars($data)) && null !== ($data->photoStripVisible ?? null)) {
            $normalized_13 = $this->normalizer->normalize($data->photoStripVisible, 'json', $context);
            $dataArray['photo_strip_visible'] = \is_iterable($normalized_13) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_13) : $normalized_13;
        }
        if (array_key_exists('securityFeaturesPresent', get_object_vars($data)) && null !== ($data->securityFeaturesPresent ?? null)) {
            $normalized_14 = $this->normalizer->normalize($data->securityFeaturesPresent, 'json', $context);
            $dataArray['security_features_present'] = \is_iterable($normalized_14) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_14) : $normalized_14;
        }
        if (array_key_exists('documentNumberValid', get_object_vars($data)) && null !== ($data->documentNumberValid ?? null)) {
            $normalized_15 = $this->normalizer->normalize($data->documentNumberValid, 'json', $context);
            $dataArray['document_number_valid'] = \is_iterable($normalized_15) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_15) : $normalized_15;
        }
        if (array_key_exists('issuerRecordMatch', get_object_vars($data)) && null !== ($data->issuerRecordMatch ?? null)) {
            $normalized_16 = $this->normalizer->normalize($data->issuerRecordMatch, 'json', $context);
            $dataArray['issuer_record_match'] = \is_iterable($normalized_16) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_16) : $normalized_16;
        }
        if (array_key_exists('over18', get_object_vars($data)) && null !== ($data->over18 ?? null)) {
            $normalized_17 = $this->normalizer->normalize($data->over18, 'json', $context);
            $dataArray['over_18'] = \is_iterable($normalized_17) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_17) : $normalized_17;
        }
        if (array_key_exists('notThePerson', get_object_vars($data)) && null !== ($data->notThePerson ?? null)) {
            $normalized_18 = $this->normalizer->normalize($data->notThePerson, 'json', $context);
            $dataArray['not_the_person'] = \is_iterable($normalized_18) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_18) : $normalized_18;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Venne\OpenAPI\Model\PhotoIdStepChecks::class => false];
    }
}