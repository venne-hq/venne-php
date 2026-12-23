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
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Venne\OpenAPI\Model\SupportingDocumentChecks::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('fields_complete', $data)) {
            $object->fieldsComplete = $this->denormalizer->denormalize($data['fields_complete'], \Venne\OpenAPI\Model\DocumentFieldsCheck::class, 'json', $context);
        }
        if (\array_key_exists('document_type_accepted', $data)) {
            $object->documentTypeAccepted = $this->denormalizer->denormalize($data['document_type_accepted'], \Venne\OpenAPI\Model\SessionCheck::class, 'json', $context);
        }
        if (\array_key_exists('issued_recently', $data)) {
            $object->issuedRecently = $this->denormalizer->denormalize($data['issued_recently'], \Venne\OpenAPI\Model\SessionCheck::class, 'json', $context);
        }
        if (\array_key_exists('not_duplicate', $data)) {
            $object->notDuplicate = $this->denormalizer->denormalize($data['not_duplicate'], \Venne\OpenAPI\Model\SessionCheck::class, 'json', $context);
        }
        if (\array_key_exists('not_a_copy', $data)) {
            $object->notACopy = $this->denormalizer->denormalize($data['not_a_copy'], \Venne\OpenAPI\Model\SessionCheck::class, 'json', $context);
        }
        if (\array_key_exists('name_match', $data)) {
            $object->nameMatch = $this->denormalizer->denormalize($data['name_match'], \Venne\OpenAPI\Model\NameMatchCheck::class, 'json', $context);
        }
        if (\array_key_exists('address_match', $data)) {
            $object->addressMatch = $this->denormalizer->denormalize($data['address_match'], \Venne\OpenAPI\Model\SessionCheck::class, 'json', $context);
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
        if (array_key_exists('issuedRecently', get_object_vars($data)) && null !== ($data->issuedRecently ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->issuedRecently, 'json', $context);
            $dataArray['issued_recently'] = \is_iterable($normalized_2) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('notDuplicate', get_object_vars($data)) && null !== ($data->notDuplicate ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->notDuplicate, 'json', $context);
            $dataArray['not_duplicate'] = \is_iterable($normalized_3) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        if (array_key_exists('notACopy', get_object_vars($data)) && null !== ($data->notACopy ?? null)) {
            $normalized_4 = $this->normalizer->normalize($data->notACopy, 'json', $context);
            $dataArray['not_a_copy'] = \is_iterable($normalized_4) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_4) : $normalized_4;
        }
        if (array_key_exists('nameMatch', get_object_vars($data)) && null !== ($data->nameMatch ?? null)) {
            $normalized_5 = $this->normalizer->normalize($data->nameMatch, 'json', $context);
            $dataArray['name_match'] = \is_iterable($normalized_5) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_5) : $normalized_5;
        }
        if (array_key_exists('addressMatch', get_object_vars($data)) && null !== ($data->addressMatch ?? null)) {
            $normalized_6 = $this->normalizer->normalize($data->addressMatch, 'json', $context);
            $dataArray['address_match'] = \is_iterable($normalized_6) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_6) : $normalized_6;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Venne\OpenAPI\Model\SupportingDocumentChecks::class => false];
    }
}