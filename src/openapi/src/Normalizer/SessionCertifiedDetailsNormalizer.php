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
class SessionCertifiedDetailsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Venne\OpenAPI\Model\SessionCertifiedDetails::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Venne\OpenAPI\Model\SessionCertifiedDetails::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Venne\OpenAPI\Model\SessionCertifiedDetails();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Venne\OpenAPI\Model\SessionCertifiedDetails::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('identity_verified', $data) && \is_int($data['identity_verified'])) {
            $data['identity_verified'] = (bool) $data['identity_verified'];
        }
        if (\array_key_exists('address_verified', $data) && \is_int($data['address_verified'])) {
            $data['address_verified'] = (bool) $data['address_verified'];
        }
        if (\array_key_exists('supplementary_code_compliant', $data) && \is_int($data['supplementary_code_compliant'])) {
            $data['supplementary_code_compliant'] = (bool) $data['supplementary_code_compliant'];
        }
        if (\array_key_exists('check_type', $data)) {
            $object->checkType = $data['check_type'];
        }
        if (\array_key_exists('identity_verified', $data)) {
            $object->identityVerified = $data['identity_verified'];
        }
        if (\array_key_exists('date_of_identity_check', $data) && $data['date_of_identity_check'] !== null) {
            $object->dateOfIdentityCheck = $data['date_of_identity_check'];
        }
        elseif (\array_key_exists('date_of_identity_check', $data)) {
            $object->dateOfIdentityCheck = null;
        }
        if (\array_key_exists('address_verified', $data) && $data['address_verified'] !== null) {
            $object->addressVerified = $data['address_verified'];
        }
        elseif (\array_key_exists('address_verified', $data)) {
            $object->addressVerified = null;
        }
        if (\array_key_exists('date_of_address_check', $data) && $data['date_of_address_check'] !== null) {
            $object->dateOfAddressCheck = $data['date_of_address_check'];
        }
        elseif (\array_key_exists('date_of_address_check', $data)) {
            $object->dateOfAddressCheck = null;
        }
        if (\array_key_exists('evidence_checked_by', $data)) {
            $object->evidenceCheckedBy = $data['evidence_checked_by'];
        }
        if (\array_key_exists('trust_framework_version', $data)) {
            $object->trustFrameworkVersion = $data['trust_framework_version'];
        }
        if (\array_key_exists('supplementary_code_compliant', $data)) {
            $object->supplementaryCodeCompliant = $data['supplementary_code_compliant'];
        }
        if (\array_key_exists('registration_entry', $data)) {
            $object->registrationEntry = $data['registration_entry'];
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('checkType', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\SessionCertifiedDetails::class, 'checkType');
        }
        $dataArray['check_type'] = $data->checkType;
        if (!array_key_exists('identityVerified', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\SessionCertifiedDetails::class, 'identityVerified');
        }
        $dataArray['identity_verified'] = $data->identityVerified;
        if (!array_key_exists('dateOfIdentityCheck', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\SessionCertifiedDetails::class, 'dateOfIdentityCheck');
        }
        $dataArray['date_of_identity_check'] = $data->dateOfIdentityCheck;
        if (!array_key_exists('addressVerified', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\SessionCertifiedDetails::class, 'addressVerified');
        }
        $dataArray['address_verified'] = $data->addressVerified;
        if (!array_key_exists('dateOfAddressCheck', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\SessionCertifiedDetails::class, 'dateOfAddressCheck');
        }
        $dataArray['date_of_address_check'] = $data->dateOfAddressCheck;
        if (!array_key_exists('evidenceCheckedBy', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\SessionCertifiedDetails::class, 'evidenceCheckedBy');
        }
        $dataArray['evidence_checked_by'] = $data->evidenceCheckedBy;
        if (!array_key_exists('trustFrameworkVersion', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\SessionCertifiedDetails::class, 'trustFrameworkVersion');
        }
        $dataArray['trust_framework_version'] = $data->trustFrameworkVersion;
        if (!array_key_exists('supplementaryCodeCompliant', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\SessionCertifiedDetails::class, 'supplementaryCodeCompliant');
        }
        $dataArray['supplementary_code_compliant'] = $data->supplementaryCodeCompliant;
        if (!array_key_exists('registrationEntry', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\SessionCertifiedDetails::class, 'registrationEntry');
        }
        $dataArray['registration_entry'] = $data->registrationEntry;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Venne\OpenAPI\Model\SessionCertifiedDetails::class => false];
    }
}