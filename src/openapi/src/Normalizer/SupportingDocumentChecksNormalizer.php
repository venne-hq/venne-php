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
class SupportingDocumentChecksNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Venne\OpenAPI\Model\SupportingDocumentChecks::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Venne\OpenAPI\Model\SupportingDocumentChecks::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Venne\OpenAPI\Model\SupportingDocumentChecks();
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
            $object->setFieldsComplete($this->denormalizer->denormalize($data['fields_complete'], \Venne\OpenAPI\Model\DocumentFieldsCheck::class, 'json', $context));
        }
        if (\array_key_exists('document_type_accepted', $data)) {
            $object->setDocumentTypeAccepted($this->denormalizer->denormalize($data['document_type_accepted'], \Venne\OpenAPI\Model\SessionCheck::class, 'json', $context));
        }
        if (\array_key_exists('issued_recently', $data)) {
            $object->setIssuedRecently($this->denormalizer->denormalize($data['issued_recently'], \Venne\OpenAPI\Model\SessionCheck::class, 'json', $context));
        }
        if (\array_key_exists('not_duplicate', $data)) {
            $object->setNotDuplicate($this->denormalizer->denormalize($data['not_duplicate'], \Venne\OpenAPI\Model\SessionCheck::class, 'json', $context));
        }
        if (\array_key_exists('not_a_copy', $data)) {
            $object->setNotACopy($this->denormalizer->denormalize($data['not_a_copy'], \Venne\OpenAPI\Model\SessionCheck::class, 'json', $context));
        }
        if (\array_key_exists('name_match', $data)) {
            $object->setNameMatch($this->denormalizer->denormalize($data['name_match'], \Venne\OpenAPI\Model\NameMatchCheck::class, 'json', $context));
        }
        if (\array_key_exists('address_match', $data)) {
            $object->setAddressMatch($this->denormalizer->denormalize($data['address_match'], \Venne\OpenAPI\Model\SessionCheck::class, 'json', $context));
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
        if ($data->isInitialized('issuedRecently') && null !== $data->getIssuedRecently()) {
            $dataArray['issued_recently'] = $data->getIssuedRecently() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getIssuedRecently(), 'json', $context));
        }
        if ($data->isInitialized('notDuplicate') && null !== $data->getNotDuplicate()) {
            $dataArray['not_duplicate'] = $data->getNotDuplicate() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getNotDuplicate(), 'json', $context));
        }
        if ($data->isInitialized('notACopy') && null !== $data->getNotACopy()) {
            $dataArray['not_a_copy'] = $data->getNotACopy() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getNotACopy(), 'json', $context));
        }
        if ($data->isInitialized('nameMatch') && null !== $data->getNameMatch()) {
            $dataArray['name_match'] = $data->getNameMatch() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getNameMatch(), 'json', $context));
        }
        if ($data->isInitialized('addressMatch') && null !== $data->getAddressMatch()) {
            $dataArray['address_match'] = $data->getAddressMatch() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getAddressMatch(), 'json', $context));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Venne\OpenAPI\Model\SupportingDocumentChecks::class => false];
    }
}