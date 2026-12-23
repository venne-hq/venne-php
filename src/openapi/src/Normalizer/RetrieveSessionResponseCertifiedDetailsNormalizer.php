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
class RetrieveSessionResponseCertifiedDetailsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Venne\OpenAPI\Model\RetrieveSessionResponseCertifiedDetails::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Venne\OpenAPI\Model\RetrieveSessionResponseCertifiedDetails::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Venne\OpenAPI\Model\RetrieveSessionResponseCertifiedDetails();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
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
            $object->setCheckType($data['check_type']);
            unset($data['check_type']);
        }
        if (\array_key_exists('identity_verified', $data)) {
            $object->setIdentityVerified($data['identity_verified']);
            unset($data['identity_verified']);
        }
        if (\array_key_exists('date_of_identity_check', $data) && $data['date_of_identity_check'] !== null) {
            $object->setDateOfIdentityCheck($data['date_of_identity_check']);
            unset($data['date_of_identity_check']);
        }
        elseif (\array_key_exists('date_of_identity_check', $data) && $data['date_of_identity_check'] === null) {
            $object->setDateOfIdentityCheck(null);
            unset($data['date_of_identity_check']);
        }
        if (\array_key_exists('address_verified', $data) && $data['address_verified'] !== null) {
            $object->setAddressVerified($data['address_verified']);
            unset($data['address_verified']);
        }
        elseif (\array_key_exists('address_verified', $data) && $data['address_verified'] === null) {
            $object->setAddressVerified(null);
            unset($data['address_verified']);
        }
        if (\array_key_exists('date_of_address_check', $data) && $data['date_of_address_check'] !== null) {
            $object->setDateOfAddressCheck($data['date_of_address_check']);
            unset($data['date_of_address_check']);
        }
        elseif (\array_key_exists('date_of_address_check', $data) && $data['date_of_address_check'] === null) {
            $object->setDateOfAddressCheck(null);
            unset($data['date_of_address_check']);
        }
        if (\array_key_exists('evidence_checked_by', $data)) {
            $object->setEvidenceCheckedBy($data['evidence_checked_by']);
            unset($data['evidence_checked_by']);
        }
        if (\array_key_exists('trust_framework_version', $data)) {
            $object->setTrustFrameworkVersion($data['trust_framework_version']);
            unset($data['trust_framework_version']);
        }
        if (\array_key_exists('supplementary_code_compliant', $data)) {
            $object->setSupplementaryCodeCompliant($data['supplementary_code_compliant']);
            unset($data['supplementary_code_compliant']);
        }
        if (\array_key_exists('registration_entry', $data)) {
            $object->setRegistrationEntry($data['registration_entry']);
            unset($data['registration_entry']);
        }
        foreach ($data as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['check_type'] = $data->getCheckType();
        $dataArray['identity_verified'] = $data->getIdentityVerified();
        $dataArray['date_of_identity_check'] = $data->getDateOfIdentityCheck();
        $dataArray['address_verified'] = $data->getAddressVerified();
        $dataArray['date_of_address_check'] = $data->getDateOfAddressCheck();
        $dataArray['evidence_checked_by'] = $data->getEvidenceCheckedBy();
        $dataArray['trust_framework_version'] = $data->getTrustFrameworkVersion();
        $dataArray['supplementary_code_compliant'] = $data->getSupplementaryCodeCompliant();
        $dataArray['registration_entry'] = $data->getRegistrationEntry();
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Venne\OpenAPI\Model\RetrieveSessionResponseCertifiedDetails::class => false];
    }
}