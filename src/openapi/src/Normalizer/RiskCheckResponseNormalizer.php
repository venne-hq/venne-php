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
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('risk_score', $data) && \is_int($data['risk_score'])) {
            $data['risk_score'] = (float) $data['risk_score'];
        }
        if (\array_key_exists('deleted', $data) && \is_int($data['deleted'])) {
            $data['deleted'] = (bool) $data['deleted'];
        }
        if (\array_key_exists('id', $data)) {
            $object->setId($data['id']);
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
        if (\array_key_exists('first_name', $data)) {
            $object->setFirstName($data['first_name']);
        }
        if (\array_key_exists('last_name', $data)) {
            $object->setLastName($data['last_name']);
        }
        if (\array_key_exists('date_of_birth', $data)) {
            $object->setDateOfBirth($data['date_of_birth']);
        }
        if (\array_key_exists('email', $data) && $data['email'] !== null) {
            $object->setEmail($data['email']);
        }
        elseif (\array_key_exists('email', $data) && $data['email'] === null) {
            $object->setEmail(null);
        }
        if (\array_key_exists('phone', $data) && $data['phone'] !== null) {
            $object->setPhone($data['phone']);
        }
        elseif (\array_key_exists('phone', $data) && $data['phone'] === null) {
            $object->setPhone(null);
        }
        if (\array_key_exists('address', $data) && $data['address'] !== null) {
            $object->setAddress($this->denormalizer->denormalize($data['address'], \Venne\OpenAPI\Model\RiskCheckResponseAddress::class, 'json', $context));
        }
        elseif (\array_key_exists('address', $data) && $data['address'] === null) {
            $object->setAddress(null);
        }
        if (\array_key_exists('enrichments', $data)) {
            $values = [];
            foreach ($data['enrichments'] as $value) {
                $values[] = $value;
            }
            $object->setEnrichments($values);
        }
        if (\array_key_exists('thresholds', $data)) {
            $object->setThresholds($this->denormalizer->denormalize($data['thresholds'], \Venne\OpenAPI\Model\RiskCheckThresholds::class, 'json', $context));
        }
        if (\array_key_exists('risk_score', $data)) {
            $object->setRiskScore($data['risk_score']);
        }
        if (\array_key_exists('recommendation', $data)) {
            $object->setRecommendation($data['recommendation']);
        }
        if (\array_key_exists('trust_signals', $data)) {
            $values_1 = [];
            foreach ($data['trust_signals'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->setTrustSignals($values_1);
        }
        if (\array_key_exists('fraud_signals', $data)) {
            $values_2 = [];
            foreach ($data['fraud_signals'] as $value_2) {
                $values_2[] = $value_2;
            }
            $object->setFraudSignals($values_2);
        }
        if (\array_key_exists('enrichment_reports', $data) && $data['enrichment_reports'] !== null) {
            $object->setEnrichmentReports($this->denormalizer->denormalize($data['enrichment_reports'], \Venne\OpenAPI\Model\RiskCheckResponseEnrichmentReports::class, 'json', $context));
        }
        elseif (\array_key_exists('enrichment_reports', $data) && $data['enrichment_reports'] === null) {
            $object->setEnrichmentReports(null);
        }
        if (\array_key_exists('created_at', $data)) {
            $object->setCreatedAt($data['created_at']);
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
        $dataArray['account_id'] = $data->getAccountId();
        $dataArray['reference_id'] = $data->getReferenceId();
        $dataArray['first_name'] = $data->getFirstName();
        $dataArray['last_name'] = $data->getLastName();
        $dataArray['date_of_birth'] = $data->getDateOfBirth();
        $dataArray['email'] = $data->getEmail();
        $dataArray['phone'] = $data->getPhone();
        $dataArray['address'] = $data->getAddress() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getAddress(), 'json', $context));
        $values = [];
        foreach ($data->getEnrichments() as $value) {
            $values[] = $value;
        }
        $dataArray['enrichments'] = $values;
        $dataArray['thresholds'] = $data->getThresholds() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getThresholds(), 'json', $context));
        $dataArray['risk_score'] = $data->getRiskScore();
        $dataArray['recommendation'] = $data->getRecommendation();
        $values_1 = [];
        foreach ($data->getTrustSignals() as $value_1) {
            $values_1[] = $value_1;
        }
        $dataArray['trust_signals'] = $values_1;
        $values_2 = [];
        foreach ($data->getFraudSignals() as $value_2) {
            $values_2[] = $value_2;
        }
        $dataArray['fraud_signals'] = $values_2;
        $dataArray['enrichment_reports'] = $data->getEnrichmentReports() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getEnrichmentReports(), 'json', $context));
        $dataArray['created_at'] = $data->getCreatedAt();
        if ($data->isInitialized('deleted') && null !== $data->getDeleted()) {
            $dataArray['deleted'] = $data->getDeleted();
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Venne\OpenAPI\Model\RiskCheckResponse::class => false];
    }
}