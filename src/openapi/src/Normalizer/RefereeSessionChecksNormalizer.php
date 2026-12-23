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
class RefereeSessionChecksNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Venne\OpenAPI\Model\RefereeSessionChecks::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Venne\OpenAPI\Model\RefereeSessionChecks::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Venne\OpenAPI\Model\RefereeSessionChecks();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Venne\OpenAPI\Model\RefereeSessionChecks::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('confirmation', $data)) {
            $object->confirmation = $this->denormalizer->denormalize($data['confirmation'], \Venne\OpenAPI\Model\RefereeConfirmationStep::class, 'json', $context);
        }
        if (\array_key_exists('identity', $data)) {
            $value = $data['identity'];
            if ((is_array($data['identity']) and (\array_key_exists('type', $data['identity']) and $data['identity']['type'] == 'PHOTO_ID') and (\array_key_exists('state', $data['identity']) and ($data['identity']['state'] == 'PASS' or $data['identity']['state'] == 'FAIL' or $data['identity']['state'] == 'IN_PROGRESS')) and \array_key_exists('submitted_at', $data['identity']) and \array_key_exists('files', $data['identity']) and \array_key_exists('document', $data['identity']) and \array_key_exists('checks', $data['identity'])) && ($data['identity']['type'] ?? null) === 'PHOTO_ID') {
                $value = $this->denormalizer->denormalize($data['identity'], \Venne\OpenAPI\Model\PhotoIdStep::class, 'json', $context);
            } elseif ((is_array($data['identity']) and (\array_key_exists('type', $data['identity']) and $data['identity']['type'] == 'DIGITAL_ID') and (\array_key_exists('state', $data['identity']) and ($data['identity']['state'] == 'PASS' or $data['identity']['state'] == 'FAIL' or $data['identity']['state'] == 'IN_PROGRESS')) and \array_key_exists('submitted_at', $data['identity']) and \array_key_exists('files', $data['identity']) and \array_key_exists('document', $data['identity']) and \array_key_exists('checks', $data['identity'])) && ($data['identity']['type'] ?? null) === 'DIGITAL_ID') {
                $value = $this->denormalizer->denormalize($data['identity'], \Venne\OpenAPI\Model\DigitalIdStep::class, 'json', $context);
            }
            $object->identity = $value;
        }
        if (\array_key_exists('liveness', $data)) {
            $object->liveness = $this->denormalizer->denormalize($data['liveness'], \Venne\OpenAPI\Model\LivenessStep::class, 'json', $context);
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
        if (array_key_exists('confirmation', get_object_vars($data)) && null !== ($data->confirmation ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->confirmation, 'json', $context);
            $dataArray['confirmation'] = \is_iterable($normalized_1) ? new \Venne\OpenAPI\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('identity', get_object_vars($data)) && null !== ($data->identity ?? null)) {
            $value = $data->identity;
            if (is_object($data->identity)) {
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
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Venne\OpenAPI\Model\RefereeSessionChecks::class => false];
    }
}