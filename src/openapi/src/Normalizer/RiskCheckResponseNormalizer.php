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
class RiskCheckResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Venne\OpenAPI\Model\RiskCheckResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Venne\OpenAPI\Model\RiskCheckResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Venne\OpenAPI\Model\RiskCheckResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Venne\OpenAPI\Model\RiskCheckResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('risk_score', $data) && \is_int($data['risk_score'])) {
            $data['risk_score'] = (float) $data['risk_score'];
        }
        if (\array_key_exists('deleted', $data) && \is_int($data['deleted'])) {
            $data['deleted'] = (bool) $data['deleted'];
        }
        if (\array_key_exists('id', $data)) {
            $object->id = $data['id'];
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
        if (\array_key_exists('first_name', $data)) {
            $object->firstName = $data['first_name'];
        }
        if (\array_key_exists('last_name', $data)) {
            $object->lastName = $data['last_name'];
        }
        if (\array_key_exists('date_of_birth', $data)) {
            $object->dateOfBirth = $data['date_of_birth'];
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
        if (\array_key_exists('enrichments', $data)) {
            $values = [];
            foreach ($data['enrichments'] as $value) {
                $values[] = $value;
            }
            $object->enrichments = $values;
        }
        if (\array_key_exists('thresholds', $data)) {
            $object->thresholds = $this->denormalizer->denormalize($data['thresholds'], \Venne\OpenAPI\Model\RiskCheckThresholds::class, 'json', $context);
        }
        if (\array_key_exists('risk_score', $data)) {
            $object->riskScore = $data['risk_score'];
        }
        if (\array_key_exists('recommendation', $data)) {
            $object->recommendation = $data['recommendation'];
        }
        if (\array_key_exists('trust_signals', $data)) {
            $values_1 = [];
            foreach ($data['trust_signals'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->trustSignals = $values_1;
        }
        if (\array_key_exists('fraud_signals', $data)) {
            $values_2 = [];
            foreach ($data['fraud_signals'] as $value_2) {
                $values_2[] = $value_2;
            }
            $object->fraudSignals = $values_2;
        }
        if (\array_key_exists('enrichment_reports', $data) && $data['enrichment_reports'] !== null) {
            $object->enrichmentReports = $this->denormalizer->denormalize($data['enrichment_reports'], \Venne\OpenAPI\Model\RiskCheckEnrichmentReports::class, 'json', $context);
        }
        elseif (\array_key_exists('enrichment_reports', $data)) {
            $object->enrichmentReports = null;
        }
        if (\array_key_exists('created_at', $data)) {
            $object->createdAt = $data['created_at'];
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
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\RiskCheckResponse::class, 'id');
        }
        $dataArray['id'] = $data->id;
        if (!array_key_exists('accountId', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\RiskCheckResponse::class, 'accountId');
        }
        $dataArray['account_id'] = $data->accountId;
        if (!array_key_exists('referenceId', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\RiskCheckResponse::class, 'referenceId');
        }
        $dataArray['reference_id'] = $data->referenceId;
        if (!array_key_exists('firstName', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\RiskCheckResponse::class, 'firstName');
        }
        $dataArray['first_name'] = $data->firstName;
        if (!array_key_exists('lastName', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\RiskCheckResponse::class, 'lastName');
        }
        $dataArray['last_name'] = $data->lastName;
        if (!array_key_exists('dateOfBirth', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\RiskCheckResponse::class, 'dateOfBirth');
        }
        $dataArray['date_of_birth'] = $data->dateOfBirth;
        if (!array_key_exists('email', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\RiskCheckResponse::class, 'email');
        }
        $dataArray['email'] = $data->email;
        if (!array_key_exists('phone', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\RiskCheckResponse::class, 'phone');
        }
        $dataArray['phone'] = $data->phone;
        if (!array_key_exists('address', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\RiskCheckResponse::class, 'address');
        }
        $normalized = $data->address === null ? null : $this->normalizer->normalize($data->address, 'json', $context);
        $dataArray['address'] = \is_iterable($normalized) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized) : $normalized;
        if (!array_key_exists('enrichments', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\RiskCheckResponse::class, 'enrichments');
        }
        $values = null;
        if (null !== $data->enrichments) {
            $values = [];
            foreach ($data->enrichments as $value) {
                $values[] = $value;
            }
        }
        $dataArray['enrichments'] = $values;
        if (!array_key_exists('thresholds', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\RiskCheckResponse::class, 'thresholds');
        }
        $normalized_1 = $data->thresholds === null ? null : $this->normalizer->normalize($data->thresholds, 'json', $context);
        $dataArray['thresholds'] = \is_iterable($normalized_1) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_1) : $normalized_1;
        if (!array_key_exists('riskScore', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\RiskCheckResponse::class, 'riskScore');
        }
        $dataArray['risk_score'] = $data->riskScore;
        if (!array_key_exists('recommendation', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\RiskCheckResponse::class, 'recommendation');
        }
        $dataArray['recommendation'] = $data->recommendation;
        if (!array_key_exists('trustSignals', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\RiskCheckResponse::class, 'trustSignals');
        }
        $values_1 = null;
        if (null !== $data->trustSignals) {
            $values_1 = [];
            foreach ($data->trustSignals as $value_1) {
                $values_1[] = $value_1;
            }
        }
        $dataArray['trust_signals'] = $values_1;
        if (!array_key_exists('fraudSignals', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\RiskCheckResponse::class, 'fraudSignals');
        }
        $values_2 = null;
        if (null !== $data->fraudSignals) {
            $values_2 = [];
            foreach ($data->fraudSignals as $value_2) {
                $values_2[] = $value_2;
            }
        }
        $dataArray['fraud_signals'] = $values_2;
        if (!array_key_exists('enrichmentReports', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\RiskCheckResponse::class, 'enrichmentReports');
        }
        $normalized_2 = $data->enrichmentReports === null ? null : $this->normalizer->normalize($data->enrichmentReports, 'json', $context);
        $dataArray['enrichment_reports'] = \is_iterable($normalized_2) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_2) : $normalized_2;
        if (!array_key_exists('createdAt', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Venne\OpenAPI\Model\RiskCheckResponse::class, 'createdAt');
        }
        $dataArray['created_at'] = $data->createdAt;
        if (array_key_exists('deleted', get_object_vars($data)) && null !== ($data->deleted ?? null)) {
            $dataArray['deleted'] = $data->deleted;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Venne\OpenAPI\Model\RiskCheckResponse::class => false];
    }
}