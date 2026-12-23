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
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('deleted', $data) && \is_int($data['deleted'])) {
            $data['deleted'] = (bool) $data['deleted'];
        }
        if (\array_key_exists('id', $data)) {
            $object->setId($data['id']);
        }
        if (\array_key_exists('status', $data)) {
            $object->setStatus($data['status']);
        }
        if (\array_key_exists('flow_id', $data)) {
            $object->setFlowId($data['flow_id']);
        }
        if (\array_key_exists('identity_profile', $data) && $data['identity_profile'] !== null) {
            $object->setIdentityProfile($data['identity_profile']);
        }
        elseif (\array_key_exists('identity_profile', $data) && $data['identity_profile'] === null) {
            $object->setIdentityProfile(null);
        }
        if (\array_key_exists('account_id', $data)) {
            $object->setAccountId($data['account_id']);
        }
        if (\array_key_exists('reference_id', $data) && $data['reference_id'] !== null) {
            $object->setReferenceId($data['reference_id']);
        }
        elseif (\array_key_exists('reference_id', $data) && $data['reference_id'] === null) {
            $object->setReferenceId(null);
        }
        if (\array_key_exists('requested_details', $data)) {
            $object->setRequestedDetails($this->denormalizer->denormalize($data['requested_details'], \Venne\OpenAPI\Model\SessionPersonDetails::class, 'json', $context));
        }
        if (\array_key_exists('verified_outputs', $data)) {
            $object->setVerifiedOutputs($this->denormalizer->denormalize($data['verified_outputs'], \Venne\OpenAPI\Model\SessionPersonDetails::class, 'json', $context));
        }
        if (\array_key_exists('redirect_urls', $data)) {
            $object->setRedirectUrls($this->denormalizer->denormalize($data['redirect_urls'], \Venne\OpenAPI\Model\RetrieveSessionRedirectUrls::class, 'json', $context));
        }
        if (\array_key_exists('review_outcome', $data) && $data['review_outcome'] !== null) {
            $object->setReviewOutcome($data['review_outcome']);
        }
        elseif (\array_key_exists('review_outcome', $data) && $data['review_outcome'] === null) {
            $object->setReviewOutcome(null);
        }
        if (\array_key_exists('certified_details', $data) && $data['certified_details'] !== null) {
            $object->setCertifiedDetails($this->denormalizer->denormalize($data['certified_details'], \Venne\OpenAPI\Model\RetrieveSessionResponseCertifiedDetails::class, 'json', $context));
        }
        elseif (\array_key_exists('certified_details', $data) && $data['certified_details'] === null) {
            $object->setCertifiedDetails(null);
        }
        if (\array_key_exists('checks', $data)) {
            $object->setChecks($this->denormalizer->denormalize($data['checks'], \Venne\OpenAPI\Model\SessionChecks::class, 'json', $context));
        }
        if (\array_key_exists('risk', $data)) {
            $object->setRisk($this->denormalizer->denormalize($data['risk'], \Venne\OpenAPI\Model\SessionRisk::class, 'json', $context));
        }
        if (\array_key_exists('report', $data) && $data['report'] !== null) {
            $object->setReport($data['report']);
        }
        elseif (\array_key_exists('report', $data) && $data['report'] === null) {
            $object->setReport(null);
        }
        if (\array_key_exists('audit_trail', $data)) {
            $values = [];
            foreach ($data['audit_trail'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Venne\OpenAPI\Model\SessionAuditEntry::class, 'json', $context);
            }
            $object->setAuditTrail($values);
        }
        if (\array_key_exists('created_at', $data)) {
            $object->setCreatedAt($data['created_at']);
        }
        if (\array_key_exists('updated_at', $data)) {
            $object->setUpdatedAt($data['updated_at']);
        }
        if (\array_key_exists('submitted_at', $data) && $data['submitted_at'] !== null) {
            $object->setSubmittedAt($data['submitted_at']);
        }
        elseif (\array_key_exists('submitted_at', $data) && $data['submitted_at'] === null) {
            $object->setSubmittedAt(null);
        }
        if (\array_key_exists('decided_at', $data) && $data['decided_at'] !== null) {
            $object->setDecidedAt($data['decided_at']);
        }
        elseif (\array_key_exists('decided_at', $data) && $data['decided_at'] === null) {
            $object->setDecidedAt(null);
        }
        if (\array_key_exists('expires_at', $data)) {
            $object->setExpiresAt($data['expires_at']);
        }
        if (\array_key_exists('deleted', $data)) {
            $object->setDeleted($data['deleted']);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['id'] = $data->getId();
        $dataArray['status'] = $data->getStatus();
        $dataArray['flow_id'] = $data->getFlowId();
        $dataArray['identity_profile'] = $data->getIdentityProfile();
        $dataArray['account_id'] = $data->getAccountId();
        $dataArray['reference_id'] = $data->getReferenceId();
        $dataArray['requested_details'] = $data->getRequestedDetails() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getRequestedDetails(), 'json', $context));
        $dataArray['verified_outputs'] = $data->getVerifiedOutputs() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getVerifiedOutputs(), 'json', $context));
        $dataArray['redirect_urls'] = $data->getRedirectUrls() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getRedirectUrls(), 'json', $context));
        $dataArray['review_outcome'] = $data->getReviewOutcome();
        $dataArray['certified_details'] = $data->getCertifiedDetails() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getCertifiedDetails(), 'json', $context));
        $dataArray['checks'] = $data->getChecks() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getChecks(), 'json', $context));
        $dataArray['risk'] = $data->getRisk() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getRisk(), 'json', $context));
        $dataArray['report'] = $data->getReport();
        $values = [];
        foreach ($data->getAuditTrail() as $value) {
            $values[] = $value === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($value, 'json', $context));
        }
        $dataArray['audit_trail'] = $values;
        $dataArray['created_at'] = $data->getCreatedAt();
        $dataArray['updated_at'] = $data->getUpdatedAt();
        $dataArray['submitted_at'] = $data->getSubmittedAt();
        $dataArray['decided_at'] = $data->getDecidedAt();
        $dataArray['expires_at'] = $data->getExpiresAt();
        if ($data->isInitialized('deleted') && null !== $data->getDeleted()) {
            $dataArray['deleted'] = $data->getDeleted();
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Venne\OpenAPI\Model\RetrieveSessionResponse::class => false];
    }
}