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
class AccountResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Venne\OpenAPI\Model\AccountResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Venne\OpenAPI\Model\AccountResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Venne\OpenAPI\Model\AccountResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Venne\OpenAPI\Model\AccountResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('deleted', $data) && \is_int($data['deleted'])) {
            $data['deleted'] = (bool) $data['deleted'];
        }
        if (\array_key_exists('id', $data)) {
            $object->id = $data['id'];
        }
        if (\array_key_exists('reference_id', $data) && $data['reference_id'] !== null) {
            $object->referenceId = $data['reference_id'];
        }
        elseif (\array_key_exists('reference_id', $data)) {
            $object->referenceId = null;
        }
        if (\array_key_exists('first_name', $data) && $data['first_name'] !== null) {
            $object->firstName = $data['first_name'];
        }
        elseif (\array_key_exists('first_name', $data)) {
            $object->firstName = null;
        }
        if (\array_key_exists('last_name', $data) && $data['last_name'] !== null) {
            $object->lastName = $data['last_name'];
        }
        elseif (\array_key_exists('last_name', $data)) {
            $object->lastName = null;
        }
        if (\array_key_exists('date_of_birth', $data) && $data['date_of_birth'] !== null) {
            $object->dateOfBirth = $data['date_of_birth'];
        }
        elseif (\array_key_exists('date_of_birth', $data)) {
            $object->dateOfBirth = null;
        }
        if (\array_key_exists('email', $data) && $data['email'] !== null) {
            $object->email = $data['email'];
        }
        elseif (\array_key_exists('email', $data)) {
            $object->email = null;
        }
        if (\array_key_exists('phone', $data) && $data['phone'] !== null) {
            $object->phone = $data['phone'];
        }
        elseif (\array_key_exists('phone', $data)) {
            $object->phone = null;
        }
        if (\array_key_exists('address', $data) && $data['address'] !== null) {
            $object->address = $this->denormalizer->denormalize($data['address'], \Venne\OpenAPI\Model\PublicAddress::class, 'json', $context);
        }
        elseif (\array_key_exists('address', $data)) {
            $object->address = null;
        }
        if (\array_key_exists('face_scan_id', $data) && $data['face_scan_id'] !== null) {
            $object->faceScanId = $data['face_scan_id'];
        }
        elseif (\array_key_exists('face_scan_id', $data)) {
            $object->faceScanId = null;
        }
        if (\array_key_exists('monitoring', $data)) {
            $object->monitoring = $this->denormalizer->denormalize($data['monitoring'], \Venne\OpenAPI\Model\AccountMonitoring::class, 'json', $context);
        }
        if (\array_key_exists('created_at', $data)) {
            $object->createdAt = $data['created_at'];
        }
        if (\array_key_exists('updated_at', $data)) {
            $object->updatedAt = $data['updated_at'];
        }
        if (\array_key_exists('blocked_at', $data) && $data['blocked_at'] !== null) {
            $object->blockedAt = $data['blocked_at'];
        }
        elseif (\array_key_exists('blocked_at', $data)) {
            $object->blockedAt = null;
        }
        if (\array_key_exists('block_details', $data) && $data['block_details'] !== null) {
            $object->blockDetails = $this->denormalizer->denormalize($data['block_details'], \Venne\OpenAPI\Model\AccountBlockDetails::class, 'json', $context);
        }
        elseif (\array_key_exists('block_details', $data)) {
            $object->blockDetails = null;
        }
        if (\array_key_exists('closed_at', $data) && $data['closed_at'] !== null) {
            $object->closedAt = $data['closed_at'];
        }
        elseif (\array_key_exists('closed_at', $data)) {
            $object->closedAt = null;
        }
        if (\array_key_exists('deleted', $data)) {
            $object->deleted = $data['deleted'];
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('id', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\AccountResponse::class, 'id');
        }
        $dataArray['id'] = $data->id;
        if (!array_key_exists('referenceId', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\AccountResponse::class, 'referenceId');
        }
        $dataArray['reference_id'] = $data->referenceId;
        if (!array_key_exists('firstName', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\AccountResponse::class, 'firstName');
        }
        $dataArray['first_name'] = $data->firstName;
        if (!array_key_exists('lastName', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\AccountResponse::class, 'lastName');
        }
        $dataArray['last_name'] = $data->lastName;
        if (!array_key_exists('dateOfBirth', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\AccountResponse::class, 'dateOfBirth');
        }
        $dataArray['date_of_birth'] = $data->dateOfBirth;
        if (!array_key_exists('email', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\AccountResponse::class, 'email');
        }
        $dataArray['email'] = $data->email;
        if (!array_key_exists('phone', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\AccountResponse::class, 'phone');
        }
        $dataArray['phone'] = $data->phone;
        if (!array_key_exists('address', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\AccountResponse::class, 'address');
        }
        $normalized = $data->address === null ? null : $this->normalizer->normalize($data->address, 'json', $context);
        $dataArray['address'] = \is_iterable($normalized) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized) : $normalized;
        if (!array_key_exists('faceScanId', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\AccountResponse::class, 'faceScanId');
        }
        $dataArray['face_scan_id'] = $data->faceScanId;
        if (!array_key_exists('monitoring', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\AccountResponse::class, 'monitoring');
        }
        $normalized_1 = $data->monitoring === null ? null : $this->normalizer->normalize($data->monitoring, 'json', $context);
        $dataArray['monitoring'] = \is_iterable($normalized_1) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_1) : $normalized_1;
        if (!array_key_exists('createdAt', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\AccountResponse::class, 'createdAt');
        }
        $dataArray['created_at'] = $data->createdAt;
        if (!array_key_exists('updatedAt', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\AccountResponse::class, 'updatedAt');
        }
        $dataArray['updated_at'] = $data->updatedAt;
        if (!array_key_exists('blockedAt', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\AccountResponse::class, 'blockedAt');
        }
        $dataArray['blocked_at'] = $data->blockedAt;
        if (!array_key_exists('blockDetails', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\AccountResponse::class, 'blockDetails');
        }
        $normalized_2 = $data->blockDetails === null ? null : $this->normalizer->normalize($data->blockDetails, 'json', $context);
        $dataArray['block_details'] = \is_iterable($normalized_2) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_2) : $normalized_2;
        if (!array_key_exists('closedAt', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\AccountResponse::class, 'closedAt');
        }
        $dataArray['closed_at'] = $data->closedAt;
        if (array_key_exists('deleted', get_object_vars($data)) && null !== ($data->deleted ?? null)) {
            $dataArray['deleted'] = $data->deleted;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Venne\OpenAPI\Model\AccountResponse::class => false];
    }
}