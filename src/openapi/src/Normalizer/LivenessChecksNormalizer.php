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
class LivenessChecksNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Venne\OpenAPI\Model\LivenessChecks::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Venne\OpenAPI\Model\LivenessChecks::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Venne\OpenAPI\Model\LivenessChecks();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('live_person', $data)) {
            $object->setLivePerson($this->denormalizer->denormalize($data['live_person'], \Venne\OpenAPI\Model\SessionCheck::class, 'json', $context));
        }
        if (\array_key_exists('face_match', $data)) {
            $object->setFaceMatch($this->denormalizer->denormalize($data['face_match'], \Venne\OpenAPI\Model\SessionCheck::class, 'json', $context));
        }
        if (\array_key_exists('not_the_person', $data)) {
            $object->setNotThePerson($this->denormalizer->denormalize($data['not_the_person'], \Venne\OpenAPI\Model\SessionCheck::class, 'json', $context));
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if ($data->isInitialized('livePerson') && null !== $data->getLivePerson()) {
            $dataArray['live_person'] = $data->getLivePerson() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getLivePerson(), 'json', $context));
        }
        if ($data->isInitialized('faceMatch') && null !== $data->getFaceMatch()) {
            $dataArray['face_match'] = $data->getFaceMatch() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getFaceMatch(), 'json', $context));
        }
        if ($data->isInitialized('notThePerson') && null !== $data->getNotThePerson()) {
            $dataArray['not_the_person'] = $data->getNotThePerson() === null ? null : new \Venne\OpenAPI\Runtime\JsonObject($this->normalizer->normalize($data->getNotThePerson(), 'json', $context));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Venne\OpenAPI\Model\LivenessChecks::class => false];
    }
}