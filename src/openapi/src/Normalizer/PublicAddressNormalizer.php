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
class PublicAddressNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Venne\OpenAPI\Model\PublicAddress::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Venne\OpenAPI\Model\PublicAddress::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Venne\OpenAPI\Model\PublicAddress();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Venne\OpenAPI\Model\PublicAddress::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('residence_number', $data) && $data['residence_number'] !== null) {
            $object->residenceNumber = $data['residence_number'];
        }
        elseif (\array_key_exists('residence_number', $data)) {
            $object->residenceNumber = null;
        }
        if (\array_key_exists('building_name', $data) && $data['building_name'] !== null) {
            $object->buildingName = $data['building_name'];
        }
        elseif (\array_key_exists('building_name', $data)) {
            $object->buildingName = null;
        }
        if (\array_key_exists('street', $data) && $data['street'] !== null) {
            $object->street = $data['street'];
        }
        elseif (\array_key_exists('street', $data)) {
            $object->street = null;
        }
        if (\array_key_exists('city', $data) && $data['city'] !== null) {
            $object->city = $data['city'];
        }
        elseif (\array_key_exists('city', $data)) {
            $object->city = null;
        }
        if (\array_key_exists('postcode', $data) && $data['postcode'] !== null) {
            $object->postcode = $data['postcode'];
        }
        elseif (\array_key_exists('postcode', $data)) {
            $object->postcode = null;
        }
        if (\array_key_exists('region', $data) && $data['region'] !== null) {
            $object->region = $data['region'];
        }
        elseif (\array_key_exists('region', $data)) {
            $object->region = null;
        }
        if (\array_key_exists('country_code', $data) && $data['country_code'] !== null) {
            $object->countryCode = $data['country_code'];
        }
        elseif (\array_key_exists('country_code', $data)) {
            $object->countryCode = null;
        }
        if (\array_key_exists('country', $data) && $data['country'] !== null) {
            $object->country = $data['country'];
        }
        elseif (\array_key_exists('country', $data)) {
            $object->country = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('residenceNumber', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\PublicAddress::class, 'residenceNumber');
        }
        $dataArray['residence_number'] = $data->residenceNumber;
        if (!array_key_exists('buildingName', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\PublicAddress::class, 'buildingName');
        }
        $dataArray['building_name'] = $data->buildingName;
        if (!array_key_exists('street', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\PublicAddress::class, 'street');
        }
        $dataArray['street'] = $data->street;
        if (!array_key_exists('city', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\PublicAddress::class, 'city');
        }
        $dataArray['city'] = $data->city;
        if (!array_key_exists('postcode', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\PublicAddress::class, 'postcode');
        }
        $dataArray['postcode'] = $data->postcode;
        if (!array_key_exists('region', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\PublicAddress::class, 'region');
        }
        $dataArray['region'] = $data->region;
        if (!array_key_exists('countryCode', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\PublicAddress::class, 'countryCode');
        }
        $dataArray['country_code'] = $data->countryCode;
        if (!array_key_exists('country', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\PublicAddress::class, 'country');
        }
        $dataArray['country'] = $data->country;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Venne\OpenAPI\Model\PublicAddress::class => false];
    }
}