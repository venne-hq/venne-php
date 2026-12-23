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
class SessionChecksNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Venne\OpenAPI\Model\SessionChecks::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Venne\OpenAPI\Model\SessionChecks::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Venne\OpenAPI\Model\SessionChecks();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Venne\OpenAPI\Model\SessionChecks::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('contact', $data)) {
            $object->contact = $this->denormalizer->denormalize($data['contact'], \Venne\OpenAPI\Model\ContactStep::class, 'json', $context);
        }
        if (\array_key_exists('identity', $data)) {
            $value = $data['identity'];
            if ((is_array($data['identity']) and (\array_key_exists('type', $data['identity']) and $data['identity']['type'] == 'PHOTO_ID') and (\array_key_exists('state', $data['identity']) and ($data['identity']['state'] == 'PASS' or $data['identity']['state'] == 'FAIL' or $data['identity']['state'] == 'IN_PROGRESS')) and \array_key_exists('submitted_at', $data['identity']) and \array_key_exists('files', $data['identity']) and \array_key_exists('document', $data['identity']) and \array_key_exists('checks', $data['identity'])) && ($data['identity']['type'] ?? null) === 'PHOTO_ID') {
                $value = $this->denormalizer->denormalize($data['identity'], \Venne\OpenAPI\Model\PhotoIdStep::class, 'json', $context);
            } elseif ((is_array($data['identity']) and (\array_key_exists('type', $data['identity']) and $data['identity']['type'] == 'DIGITAL_ID') and (\array_key_exists('state', $data['identity']) and ($data['identity']['state'] == 'PASS' or $data['identity']['state'] == 'FAIL' or $data['identity']['state'] == 'IN_PROGRESS')) and \array_key_exists('submitted_at', $data['identity']) and \array_key_exists('files', $data['identity']) and \array_key_exists('document', $data['identity']) and \array_key_exists('checks', $data['identity'])) && ($data['identity']['type'] ?? null) === 'DIGITAL_ID') {
                $value = $this->denormalizer->denormalize($data['identity'], \Venne\OpenAPI\Model\DigitalIdStep::class, 'json', $context);
            } elseif ((is_array($data['identity']) and (\array_key_exists('type', $data['identity']) and ($data['identity']['type'] == 'PERSONAL_REFEREE' or $data['identity']['type'] == 'PROFESSIONAL_REFEREE')) and (\array_key_exists('state', $data['identity']) and ($data['identity']['state'] == 'PASS' or $data['identity']['state'] == 'FAIL' or $data['identity']['state'] == 'IN_PROGRESS')) and \array_key_exists('submitted_at', $data['identity']) and \array_key_exists('relationship', $data['identity']) and \array_key_exists('organisation', $data['identity']) and \array_key_exists('checks', $data['identity']) and \array_key_exists('referee', $data['identity'])) && ([] !== \array_intersect_key($data['identity'], ['relationship' => true, 'organisation' => true, 'referee' => true]) && [] === \array_intersect_key($data['identity'], ['reason' => true]))) {
                $value = $this->denormalizer->denormalize($data['identity'], \Venne\OpenAPI\Model\RefereeStep::class, 'json', $context);
            }
            $object->identity = $value;
        }
        if (\array_key_exists('liveness', $data)) {
            $object->liveness = $this->denormalizer->denormalize($data['liveness'], \Venne\OpenAPI\Model\LivenessStep::class, 'json', $context);
        }
        if (\array_key_exists('address', $data)) {
            $value_1 = $data['address'];
            if ((is_array($data['address']) and (\array_key_exists('type', $data['address']) and $data['address']['type'] == 'OFFICIAL_RECORDS') and (\array_key_exists('state', $data['address']) and ($data['address']['state'] == 'PASS' or $data['address']['state'] == 'FAIL' or $data['address']['state'] == 'IN_PROGRESS')) and \array_key_exists('submitted_at', $data['address']) and \array_key_exists('checks', $data['address'])) && ($data['address']['type'] ?? null) === 'OFFICIAL_RECORDS') {
                $value_1 = $this->denormalizer->denormalize($data['address'], \Venne\OpenAPI\Model\OfficialRecordsStep::class, 'json', $context);
            } elseif ((is_array($data['address']) and (\array_key_exists('type', $data['address']) and $data['address']['type'] == 'SUPPORTING_DOCUMENT') and (\array_key_exists('state', $data['address']) and ($data['address']['state'] == 'PASS' or $data['address']['state'] == 'FAIL' or $data['address']['state'] == 'IN_PROGRESS')) and \array_key_exists('documents', $data['address'])) && ($data['address']['type'] ?? null) === 'SUPPORTING_DOCUMENT') {
                $value_1 = $this->denormalizer->denormalize($data['address'], \Venne\OpenAPI\Model\SupportingDocumentsStep::class, 'json', $context);
            } elseif ((is_array($data['address']) and (\array_key_exists('type', $data['address']) and $data['address']['type'] == 'DIGITAL_ID') and (\array_key_exists('state', $data['address']) and ($data['address']['state'] == 'PASS' or $data['address']['state'] == 'FAIL' or $data['address']['state'] == 'IN_PROGRESS')) and \array_key_exists('submitted_at', $data['address']) and \array_key_exists('address', $data['address'])) && ($data['address']['type'] ?? null) === 'DIGITAL_ID') {
                $value_1 = $this->denormalizer->denormalize($data['address'], \Venne\OpenAPI\Model\DigitalIdAddressStep::class, 'json', $context);
            }
            $object->address = $value_1;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('contact', get_object_vars($data)) && null !== ($data->contact ?? null)) {
            $normalized = $this->normalizer->normalize($data->contact, 'json', $context);
            $dataArray['contact'] = \is_iterable($normalized) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('identity', get_object_vars($data)) && null !== ($data->identity ?? null)) {
            $value = $data->identity;
            if (is_object($data->identity)) {
                $normalized_1 = $this->normalizer->normalize($data->identity, 'json', $context);
                $value = \is_iterable($normalized_1) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_1) : $normalized_1;
            } elseif (is_object($data->identity)) {
                $normalized_2 = $this->normalizer->normalize($data->identity, 'json', $context);
                $value = \is_iterable($normalized_2) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_2) : $normalized_2;
            } elseif (is_object($data->identity)) {
                $normalized_3 = $this->normalizer->normalize($data->identity, 'json', $context);
                $value = \is_iterable($normalized_3) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_3) : $normalized_3;
            }
            $dataArray['identity'] = $value;
        }
        if (array_key_exists('liveness', get_object_vars($data)) && null !== ($data->liveness ?? null)) {
            $normalized_4 = $this->normalizer->normalize($data->liveness, 'json', $context);
            $dataArray['liveness'] = \is_iterable($normalized_4) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_4) : $normalized_4;
        }
        if (array_key_exists('address', get_object_vars($data)) && null !== ($data->address ?? null)) {
            $value_1 = $data->address;
            if (is_object($data->address)) {
                $normalized_5 = $this->normalizer->normalize($data->address, 'json', $context);
                $value_1 = \is_iterable($normalized_5) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_5) : $normalized_5;
            } elseif (is_object($data->address)) {
                $normalized_6 = $this->normalizer->normalize($data->address, 'json', $context);
                $value_1 = \is_iterable($normalized_6) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_6) : $normalized_6;
            } elseif (is_object($data->address)) {
                $normalized_7 = $this->normalizer->normalize($data->address, 'json', $context);
                $value_1 = \is_iterable($normalized_7) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_7) : $normalized_7;
            }
            $dataArray['address'] = $value_1;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Venne\OpenAPI\Model\SessionChecks::class => false];
    }
}