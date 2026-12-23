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
class RetrieveSessionResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Venne\OpenAPI\Model\RetrieveSessionResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Venne\OpenAPI\Model\RetrieveSessionResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Venne\OpenAPI\Model\RetrieveSessionResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Venne\OpenAPI\Model\RetrieveSessionResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('status', $data)) {
            $object->status = $data['status'];
        }
        if (\array_key_exists('flow_id', $data)) {
            $object->flowId = $data['flow_id'];
        }
        if (\array_key_exists('identity_profile', $data) && $data['identity_profile'] !== null) {
            $object->identityProfile = $data['identity_profile'];
        }
        elseif (\array_key_exists('identity_profile', $data)) {
            $object->identityProfile = null;
        }
        if (\array_key_exists('account_id', $data)) {
            $object->accountId = $data['account_id'];
        }
        if (\array_key_exists('reference_id', $data) && $data['reference_id'] !== null) {
            $object->referenceId = $data['reference_id'];
        }
        elseif (\array_key_exists('reference_id', $data)) {
            $object->referenceId = null;
        }
        if (\array_key_exists('requested_details', $data)) {
            $object->requestedDetails = $this->denormalizer->denormalize($data['requested_details'], \Venne\OpenAPI\Model\SessionPersonDetails::class, 'json', $context);
        }
        if (\array_key_exists('verified_outputs', $data)) {
            $object->verifiedOutputs = $this->denormalizer->denormalize($data['verified_outputs'], \Venne\OpenAPI\Model\SessionPersonDetails::class, 'json', $context);
        }
        if (\array_key_exists('redirect_urls', $data)) {
            $object->redirectUrls = $this->denormalizer->denormalize($data['redirect_urls'], \Venne\OpenAPI\Model\RetrieveSessionRedirectUrls::class, 'json', $context);
        }
        if (\array_key_exists('review_outcome', $data) && $data['review_outcome'] !== null) {
            $object->reviewOutcome = $data['review_outcome'];
        }
        elseif (\array_key_exists('review_outcome', $data)) {
            $object->reviewOutcome = null;
        }
        if (\array_key_exists('certified_details', $data) && $data['certified_details'] !== null) {
            $object->certifiedDetails = $this->denormalizer->denormalize($data['certified_details'], \Venne\OpenAPI\Model\SessionCertifiedDetails::class, 'json', $context);
        }
        elseif (\array_key_exists('certified_details', $data)) {
            $object->certifiedDetails = null;
        }
        if (\array_key_exists('checks', $data)) {
            $object->checks = $this->denormalizer->denormalize($data['checks'], \Venne\OpenAPI\Model\SessionChecks::class, 'json', $context);
        }
        if (\array_key_exists('risk', $data)) {
            $object->risk = $this->denormalizer->denormalize($data['risk'], \Venne\OpenAPI\Model\SessionRisk::class, 'json', $context);
        }
        if (\array_key_exists('report', $data) && $data['report'] !== null) {
            $object->report = $data['report'];
        }
        elseif (\array_key_exists('report', $data)) {
            $object->report = null;
        }
        if (\array_key_exists('audit_trail', $data)) {
            $values = [];
            foreach ($data['audit_trail'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Venne\OpenAPI\Model\SessionAuditEntry::class, 'json', $context);
            }
            $object->auditTrail = $values;
        }
        if (\array_key_exists('created_at', $data)) {
            $object->createdAt = $data['created_at'];
        }
        if (\array_key_exists('updated_at', $data)) {
            $object->updatedAt = $data['updated_at'];
        }
        if (\array_key_exists('submitted_at', $data) && $data['submitted_at'] !== null) {
            $object->submittedAt = $data['submitted_at'];
        }
        elseif (\array_key_exists('submitted_at', $data)) {
            $object->submittedAt = null;
        }
        if (\array_key_exists('decided_at', $data) && $data['decided_at'] !== null) {
            $object->decidedAt = $data['decided_at'];
        }
        elseif (\array_key_exists('decided_at', $data)) {
            $object->decidedAt = null;
        }
        if (\array_key_exists('expires_at', $data)) {
            $object->expiresAt = $data['expires_at'];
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
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\RetrieveSessionResponse::class, 'id');
        }
        $dataArray['id'] = $data->id;
        if (!array_key_exists('status', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\RetrieveSessionResponse::class, 'status');
        }
        $dataArray['status'] = $data->status;
        if (!array_key_exists('flowId', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\RetrieveSessionResponse::class, 'flowId');
        }
        $dataArray['flow_id'] = $data->flowId;
        if (!array_key_exists('identityProfile', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\RetrieveSessionResponse::class, 'identityProfile');
        }
        $dataArray['identity_profile'] = $data->identityProfile;
        if (!array_key_exists('accountId', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\RetrieveSessionResponse::class, 'accountId');
        }
        $dataArray['account_id'] = $data->accountId;
        if (!array_key_exists('referenceId', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\RetrieveSessionResponse::class, 'referenceId');
        }
        $dataArray['reference_id'] = $data->referenceId;
        if (!array_key_exists('requestedDetails', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\RetrieveSessionResponse::class, 'requestedDetails');
        }
        $normalized = $data->requestedDetails === null ? null : $this->normalizer->normalize($data->requestedDetails, 'json', $context);
        $dataArray['requested_details'] = \is_iterable($normalized) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized) : $normalized;
        if (!array_key_exists('verifiedOutputs', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\RetrieveSessionResponse::class, 'verifiedOutputs');
        }
        $normalized_1 = $data->verifiedOutputs === null ? null : $this->normalizer->normalize($data->verifiedOutputs, 'json', $context);
        $dataArray['verified_outputs'] = \is_iterable($normalized_1) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_1) : $normalized_1;
        if (!array_key_exists('redirectUrls', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\RetrieveSessionResponse::class, 'redirectUrls');
        }
        $normalized_2 = $data->redirectUrls === null ? null : $this->normalizer->normalize($data->redirectUrls, 'json', $context);
        $dataArray['redirect_urls'] = \is_iterable($normalized_2) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_2) : $normalized_2;
        if (!array_key_exists('reviewOutcome', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\RetrieveSessionResponse::class, 'reviewOutcome');
        }
        $dataArray['review_outcome'] = $data->reviewOutcome;
        if (!array_key_exists('certifiedDetails', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\RetrieveSessionResponse::class, 'certifiedDetails');
        }
        $normalized_3 = $data->certifiedDetails === null ? null : $this->normalizer->normalize($data->certifiedDetails, 'json', $context);
        $dataArray['certified_details'] = \is_iterable($normalized_3) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_3) : $normalized_3;
        if (!array_key_exists('checks', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\RetrieveSessionResponse::class, 'checks');
        }
        $normalized_4 = $data->checks === null ? null : $this->normalizer->normalize($data->checks, 'json', $context);
        $dataArray['checks'] = \is_iterable($normalized_4) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_4) : $normalized_4;
        if (!array_key_exists('risk', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\RetrieveSessionResponse::class, 'risk');
        }
        $normalized_5 = $data->risk === null ? null : $this->normalizer->normalize($data->risk, 'json', $context);
        $dataArray['risk'] = \is_iterable($normalized_5) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_5) : $normalized_5;
        if (!array_key_exists('report', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\RetrieveSessionResponse::class, 'report');
        }
        $dataArray['report'] = $data->report;
        if (!array_key_exists('auditTrail', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\RetrieveSessionResponse::class, 'auditTrail');
        }
        $values = null;
        if (null !== $data->auditTrail) {
            $values = [];
            foreach ($data->auditTrail as $value) {
                $normalized_6 = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized_6) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_6) : $normalized_6;
            }
        }
        $dataArray['audit_trail'] = $values;
        if (!array_key_exists('createdAt', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\RetrieveSessionResponse::class, 'createdAt');
        }
        $dataArray['created_at'] = $data->createdAt;
        if (!array_key_exists('updatedAt', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\RetrieveSessionResponse::class, 'updatedAt');
        }
        $dataArray['updated_at'] = $data->updatedAt;
        if (!array_key_exists('submittedAt', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\RetrieveSessionResponse::class, 'submittedAt');
        }
        $dataArray['submitted_at'] = $data->submittedAt;
        if (!array_key_exists('decidedAt', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\RetrieveSessionResponse::class, 'decidedAt');
        }
        $dataArray['decided_at'] = $data->decidedAt;
        if (!array_key_exists('expiresAt', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\RetrieveSessionResponse::class, 'expiresAt');
        }
        $dataArray['expires_at'] = $data->expiresAt;
        if (array_key_exists('deleted', get_object_vars($data)) && null !== ($data->deleted ?? null)) {
            $dataArray['deleted'] = $data->deleted;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Venne\OpenAPI\Model\RetrieveSessionResponse::class => false];
    }
}