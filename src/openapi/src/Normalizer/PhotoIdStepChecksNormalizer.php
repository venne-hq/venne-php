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
        if (\array_key_exists('document_type_accepted', $data)) {
            $object->setDocumentTypeAccepted($this->denormalizer->denormalize($data['document_type_accepted'], \Venne\OpenAPI\Model\SessionCheck::class, 'json', $context));
        }
        if (\array_key_exists('issuing_country_accepted', $data)) {
            $object->setIssuingCountryAccepted($this->denormalizer->denormalize($data['issuing_country_accepted'], \Venne\OpenAPI\Model\IssuingCountryCheck::class, 'json', $context));
        }
        if (\array_key_exists('face_present', $data)) {
            $object->setFacePresent($this->denormalizer->denormalize($data['face_present'], \Venne\OpenAPI\Model\SessionCheck::class, 'json', $context));
        }
        if (\array_key_exists('document_recognised', $data)) {
            $object->setDocumentRecognised($this->denormalizer->denormalize($data['document_recognised'], \Venne\OpenAPI\Model\DocumentRecognisedCheck::class, 'json', $context));
        }
        if (\array_key_exists('dates_valid', $data)) {
            $object->setDatesValid($this->denormalizer->denormalize($data['dates_valid'], \Venne\OpenAPI\Model\SessionCheck::class, 'json', $context));
        }
        if (\array_key_exists('not_sample', $data)) {
            $object->setNotSample($this->denormalizer->denormalize($data['not_sample'], \Venne\OpenAPI\Model\NotSampleCheck::class, 'json', $context));
        }
        if (\array_key_exists('not_tampered', $data)) {
            $object->setNotTampered($this->denormalizer->denormalize($data['not_tampered'], \Venne\OpenAPI\Model\NotTamperedCheck::class, 'json', $context));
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
        if (\array_key_exists('mrz_match', $data)) {
            $object->setMrzMatch($this->denormalizer->denormalize($data['mrz_match'], \Venne\OpenAPI\Model\SessionCheck::class, 'json', $context));
        }
        if (\array_key_exists('mrz_format_valid', $data)) {
            $object->setMrzFormatValid($this->denormalizer->denormalize($data['mrz_format_valid'], \Venne\OpenAPI\Model\SessionCheck::class, 'json', $context));
        }
        if (\array_key_exists('photo_strip_visible', $data)) {
            $object->setPhotoStripVisible($this->denormalizer->denormalize($data['photo_strip_visible'], \Venne\OpenAPI\Model\SessionCheck::class, 'json', $context));
        }
        if (\array_key_exists('security_features_present', $data)) {
            $object->setSecurityFeaturesPresent($this->denormalizer->denormalize($data['security_features_present'], \Venne\OpenAPI\Model\SecurityFeaturesCheck::class, 'json', $context));
        }
        if (\array_key_exists('document_number_valid', $data)) {
            $object->setDocumentNumberValid($this->denormalizer->denormalize($data['document_number_valid'], \Venne\OpenAPI\Model\SessionCheck::class, 'json', $context));
        }
        if (\array_key_exists('issuer_record_match', $data)) {
            $object->setIssuerRecordMatch($this->denormalizer->denormalize($data['issuer_record_match'], \Venne\OpenAPI\Model\IssuerRecordCheck::class, 'json', $context));
        }
        if (\array_key_exists('over_18', $data)) {
            $object->setOver18($this->denormalizer->denormalize($data['over_18'], \Venne\OpenAPI\Model\SessionCheck::class, 'json', $context));
        }
        if (\array_key_exists('not_the_person', $data)) {
            $object->setNotThePerson($this->denormalizer->denormalize($data['not_the_person'], \Venne\OpenAPI\Model\SessionCheck::class, 'json', $context));
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if ($data->isInitialized('fieldsComplete') && null !== $data->getFieldsComplete()) {
            $dataArray['fields_complete'] = $data->getFieldsComplete() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getFieldsComplete(), 'json', $context));
        }
        if ($data->isInitialized('documentTypeAccepted') && null !== $data->getDocumentTypeAccepted()) {
            $dataArray['document_type_accepted'] = $data->getDocumentTypeAccepted() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getDocumentTypeAccepted(), 'json', $context));
        }
        if ($data->isInitialized('issuingCountryAccepted') && null !== $data->getIssuingCountryAccepted()) {
            $dataArray['issuing_country_accepted'] = $data->getIssuingCountryAccepted() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getIssuingCountryAccepted(), 'json', $context));
        }
        if ($data->isInitialized('facePresent') && null !== $data->getFacePresent()) {
            $dataArray['face_present'] = $data->getFacePresent() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getFacePresent(), 'json', $context));
        }
        if ($data->isInitialized('documentRecognised') && null !== $data->getDocumentRecognised()) {
            $dataArray['document_recognised'] = $data->getDocumentRecognised() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getDocumentRecognised(), 'json', $context));
        }
        if ($data->isInitialized('datesValid') && null !== $data->getDatesValid()) {
            $dataArray['dates_valid'] = $data->getDatesValid() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getDatesValid(), 'json', $context));
        }
        if ($data->isInitialized('notSample') && null !== $data->getNotSample()) {
            $dataArray['not_sample'] = $data->getNotSample() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getNotSample(), 'json', $context));
        }
        if ($data->isInitialized('notTampered') && null !== $data->getNotTampered()) {
            $dataArray['not_tampered'] = $data->getNotTampered() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getNotTampered(), 'json', $context));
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
        if ($data->isInitialized('mrzMatch') && null !== $data->getMrzMatch()) {
            $dataArray['mrz_match'] = $data->getMrzMatch() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getMrzMatch(), 'json', $context));
        }
        if ($data->isInitialized('mrzFormatValid') && null !== $data->getMrzFormatValid()) {
            $dataArray['mrz_format_valid'] = $data->getMrzFormatValid() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getMrzFormatValid(), 'json', $context));
        }
        if ($data->isInitialized('photoStripVisible') && null !== $data->getPhotoStripVisible()) {
            $dataArray['photo_strip_visible'] = $data->getPhotoStripVisible() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getPhotoStripVisible(), 'json', $context));
        }
        if ($data->isInitialized('securityFeaturesPresent') && null !== $data->getSecurityFeaturesPresent()) {
            $dataArray['security_features_present'] = $data->getSecurityFeaturesPresent() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getSecurityFeaturesPresent(), 'json', $context));
        }
        if ($data->isInitialized('documentNumberValid') && null !== $data->getDocumentNumberValid()) {
            $dataArray['document_number_valid'] = $data->getDocumentNumberValid() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getDocumentNumberValid(), 'json', $context));
        }
        if ($data->isInitialized('issuerRecordMatch') && null !== $data->getIssuerRecordMatch()) {
            $dataArray['issuer_record_match'] = $data->getIssuerRecordMatch() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getIssuerRecordMatch(), 'json', $context));
        }
        if ($data->isInitialized('over18') && null !== $data->getOver18()) {
            $dataArray['over_18'] = $data->getOver18() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getOver18(), 'json', $context));
        }
        if ($data->isInitialized('notThePerson') && null !== $data->getNotThePerson()) {
            $dataArray['not_the_person'] = $data->getNotThePerson() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getNotThePerson(), 'json', $context));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Venne\OpenAPI\Model\PhotoIdStepChecks::class => false];
    }
}