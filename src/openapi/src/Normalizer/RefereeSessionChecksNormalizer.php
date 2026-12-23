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
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('contact', $data)) {
            $object->setContact($this->denormalizer->denormalize($data['contact'], \Venne\OpenAPI\Model\ContactStep::class, 'json', $context));
        }
        if (\array_key_exists('confirmation', $data)) {
            $object->setConfirmation($this->denormalizer->denormalize($data['confirmation'], \Venne\OpenAPI\Model\RefereeConfirmationStep::class, 'json', $context));
        }
        if (\array_key_exists('identity', $data)) {
            $value = $data['identity'];
            if (is_array($data['identity']) and (\array_key_exists('type', $data['identity']) and $data['identity']['type'] == 'PHOTO_ID') and (\array_key_exists('state', $data['identity']) and ($data['identity']['state'] == 'PASS' or $data['identity']['state'] == 'FAIL' or $data['identity']['state'] == 'IN_PROGRESS')) and \array_key_exists('submitted_at', $data['identity']) and \array_key_exists('files', $data['identity']) and \array_key_exists('document', $data['identity']) and \array_key_exists('checks', $data['identity'])) {
                $value = $this->denormalizer->denormalize($data['identity'], \Venne\OpenAPI\Model\PhotoIdStep::class, 'json', $context);
            } elseif (is_array($data['identity']) and (\array_key_exists('type', $data['identity']) and $data['identity']['type'] == 'DIGITAL_ID') and (\array_key_exists('state', $data['identity']) and ($data['identity']['state'] == 'PASS' or $data['identity']['state'] == 'FAIL' or $data['identity']['state'] == 'IN_PROGRESS')) and \array_key_exists('submitted_at', $data['identity']) and \array_key_exists('files', $data['identity']) and \array_key_exists('document', $data['identity']) and \array_key_exists('checks', $data['identity'])) {
                $value = $this->denormalizer->denormalize($data['identity'], \Venne\OpenAPI\Model\DigitalIdStep::class, 'json', $context);
            }
            $object->setIdentity($value);
        }
        if (\array_key_exists('liveness', $data)) {
            $object->setLiveness($this->denormalizer->denormalize($data['liveness'], \Venne\OpenAPI\Model\LivenessStep::class, 'json', $context));
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if ($data->isInitialized('contact') && null !== $data->getContact()) {
            $dataArray['contact'] = $data->getContact() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getContact(), 'json', $context));
        }
        if ($data->isInitialized('confirmation') && null !== $data->getConfirmation()) {
            $dataArray['confirmation'] = $data->getConfirmation() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getConfirmation(), 'json', $context));
        }
        if ($data->isInitialized('identity') && null !== $data->getIdentity()) {
            $value = $data->getIdentity();
            if (is_object($data->getIdentity())) {
                $value = $data->getIdentity() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getIdentity(), 'json', $context));
            } elseif (is_object($data->getIdentity())) {
                $value = $data->getIdentity() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getIdentity(), 'json', $context));
            }
            $dataArray['identity'] = $value;
        }
        if ($data->isInitialized('liveness') && null !== $data->getLiveness()) {
            $dataArray['liveness'] = $data->getLiveness() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getLiveness(), 'json', $context));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Venne\OpenAPI\Model\RefereeSessionChecks::class => false];
    }
}