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
class DigitalIdStepNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Venne\OpenAPI\Model\DigitalIdStep::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Venne\OpenAPI\Model\DigitalIdStep::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Venne\OpenAPI\Model\DigitalIdStep();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('type', $data)) {
            $object->setType($data['type']);
        }
        if (\array_key_exists('state', $data)) {
            $object->setState($data['state']);
        }
        if (\array_key_exists('submitted_at', $data)) {
            $object->setSubmittedAt($data['submitted_at']);
        }
        if (\array_key_exists('reason', $data)) {
            $object->setReason($data['reason']);
        }
        if (\array_key_exists('files', $data)) {
            $object->setFiles($this->denormalizer->denormalize($data['files'], \Venne\OpenAPI\Model\DigitalIdFiles::class, 'json', $context));
        }
        if (\array_key_exists('document', $data)) {
            $object->setDocument($this->denormalizer->denormalize($data['document'], \Venne\OpenAPI\Model\DigitalIdDocument::class, 'json', $context));
        }
        if (\array_key_exists('checks', $data)) {
            $object->setChecks($this->denormalizer->denormalize($data['checks'], \Venne\OpenAPI\Model\DigitalIdStepChecks::class, 'json', $context));
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['type'] = $data->getType();
        $dataArray['state'] = $data->getState();
        $dataArray['submitted_at'] = $data->getSubmittedAt();
        if ($data->isInitialized('reason') && null !== $data->getReason()) {
            $dataArray['reason'] = $data->getReason();
        }
        $dataArray['files'] = $data->getFiles() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getFiles(), 'json', $context));
        $dataArray['document'] = $data->getDocument() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getDocument(), 'json', $context));
        $dataArray['checks'] = $data->getChecks() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getChecks(), 'json', $context));
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Venne\OpenAPI\Model\DigitalIdStep::class => false];
    }
}