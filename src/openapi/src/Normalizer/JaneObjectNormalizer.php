<?php

namespace Venne\OpenAPI\Normalizer;

use Venne\OpenAPI\Runtime\Normalizer\CheckArray;
use Venne\OpenAPI\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class JaneObjectNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    protected $normalizers = [
        
        \Venne\OpenAPI\Model\CreateSessionResponse::class => \Venne\OpenAPI\Normalizer\CreateSessionResponseNormalizer::class,
        
        \Venne\OpenAPI\Model\HttpErrorBody::class => \Venne\OpenAPI\Normalizer\HttpErrorBodyNormalizer::class,
        
        \Venne\OpenAPI\Model\AddressParams::class => \Venne\OpenAPI\Normalizer\AddressParamsNormalizer::class,
        
        \Venne\OpenAPI\Model\SessionRedirectUrls::class => \Venne\OpenAPI\Normalizer\SessionRedirectUrlsNormalizer::class,
        
        \Venne\OpenAPI\Model\CreateSessionRequest::class => \Venne\OpenAPI\Normalizer\CreateSessionRequestNormalizer::class,
        
        \Venne\OpenAPI\Model\SessionAddress::class => \Venne\OpenAPI\Normalizer\SessionAddressNormalizer::class,
        
        \Venne\OpenAPI\Model\SessionPersonDetails::class => \Venne\OpenAPI\Normalizer\SessionPersonDetailsNormalizer::class,
        
        \Venne\OpenAPI\Model\RetrieveSessionRedirectUrls::class => \Venne\OpenAPI\Normalizer\RetrieveSessionRedirectUrlsNormalizer::class,
        
        \Venne\OpenAPI\Model\SessionCertifiedDetails::class => \Venne\OpenAPI\Normalizer\SessionCertifiedDetailsNormalizer::class,
        
        \Venne\OpenAPI\Model\ContactDetail::class => \Venne\OpenAPI\Normalizer\ContactDetailNormalizer::class,
        
        \Venne\OpenAPI\Model\ContactStep::class => \Venne\OpenAPI\Normalizer\ContactStepNormalizer::class,
        
        \Venne\OpenAPI\Model\DocumentFiles::class => \Venne\OpenAPI\Normalizer\DocumentFilesNormalizer::class,
        
        \Venne\OpenAPI\Model\PhotoIdDocument::class => \Venne\OpenAPI\Normalizer\PhotoIdDocumentNormalizer::class,
        
        \Venne\OpenAPI\Model\SessionCheck::class => \Venne\OpenAPI\Normalizer\SessionCheckNormalizer::class,
        
        \Venne\OpenAPI\Model\IssuingCountryCheck::class => \Venne\OpenAPI\Normalizer\IssuingCountryCheckNormalizer::class,
        
        \Venne\OpenAPI\Model\DocumentRecognisedCheck::class => \Venne\OpenAPI\Normalizer\DocumentRecognisedCheckNormalizer::class,
        
        \Venne\OpenAPI\Model\NotSampleCheck::class => \Venne\OpenAPI\Normalizer\NotSampleCheckNormalizer::class,
        
        \Venne\OpenAPI\Model\NotTamperedCheck::class => \Venne\OpenAPI\Normalizer\NotTamperedCheckNormalizer::class,
        
        \Venne\OpenAPI\Model\NotExpiredCheck::class => \Venne\OpenAPI\Normalizer\NotExpiredCheckNormalizer::class,
        
        \Venne\OpenAPI\Model\NameMatchCheck::class => \Venne\OpenAPI\Normalizer\NameMatchCheckNormalizer::class,
        
        \Venne\OpenAPI\Model\SecurityFeaturesCheck::class => \Venne\OpenAPI\Normalizer\SecurityFeaturesCheckNormalizer::class,
        
        \Venne\OpenAPI\Model\IssuerRecordCheck::class => \Venne\OpenAPI\Normalizer\IssuerRecordCheckNormalizer::class,
        
        \Venne\OpenAPI\Model\PhotoIdStepChecks::class => \Venne\OpenAPI\Normalizer\PhotoIdStepChecksNormalizer::class,
        
        \Venne\OpenAPI\Model\PhotoIdStep::class => \Venne\OpenAPI\Normalizer\PhotoIdStepNormalizer::class,
        
        \Venne\OpenAPI\Model\DigitalIdFiles::class => \Venne\OpenAPI\Normalizer\DigitalIdFilesNormalizer::class,
        
        \Venne\OpenAPI\Model\EvisaWorkConditions::class => \Venne\OpenAPI\Normalizer\EvisaWorkConditionsNormalizer::class,
        
        \Venne\OpenAPI\Model\DigitalIdDocument::class => \Venne\OpenAPI\Normalizer\DigitalIdDocumentNormalizer::class,
        
        \Venne\OpenAPI\Model\RecordFoundCheck::class => \Venne\OpenAPI\Normalizer\RecordFoundCheckNormalizer::class,
        
        \Venne\OpenAPI\Model\ValidFromCheck::class => \Venne\OpenAPI\Normalizer\ValidFromCheckNormalizer::class,
        
        \Venne\OpenAPI\Model\DigitalIdStepChecks::class => \Venne\OpenAPI\Normalizer\DigitalIdStepChecksNormalizer::class,
        
        \Venne\OpenAPI\Model\DigitalIdStep::class => \Venne\OpenAPI\Normalizer\DigitalIdStepNormalizer::class,
        
        \Venne\OpenAPI\Model\RefereeChecks::class => \Venne\OpenAPI\Normalizer\RefereeChecksNormalizer::class,
        
        \Venne\OpenAPI\Model\RefereeConfirmationStep::class => \Venne\OpenAPI\Normalizer\RefereeConfirmationStepNormalizer::class,
        
        \Venne\OpenAPI\Model\LivenessChecks::class => \Venne\OpenAPI\Normalizer\LivenessChecksNormalizer::class,
        
        \Venne\OpenAPI\Model\LivenessStep::class => \Venne\OpenAPI\Normalizer\LivenessStepNormalizer::class,
        
        \Venne\OpenAPI\Model\RefereeSessionChecks::class => \Venne\OpenAPI\Normalizer\RefereeSessionChecksNormalizer::class,
        
        \Venne\OpenAPI\Model\SessionAmlDataset::class => \Venne\OpenAPI\Normalizer\SessionAmlDatasetNormalizer::class,
        
        \Venne\OpenAPI\Model\SessionAmlMatch::class => \Venne\OpenAPI\Normalizer\SessionAmlMatchNormalizer::class,
        
        \Venne\OpenAPI\Model\SessionAmlCheck::class => \Venne\OpenAPI\Normalizer\SessionAmlCheckNormalizer::class,
        
        \Venne\OpenAPI\Model\SessionAmlChecks::class => \Venne\OpenAPI\Normalizer\SessionAmlChecksNormalizer::class,
        
        \Venne\OpenAPI\Model\SessionAmlReport::class => \Venne\OpenAPI\Normalizer\SessionAmlReportNormalizer::class,
        
        \Venne\OpenAPI\Model\SessionOnlineFootprintCheck::class => \Venne\OpenAPI\Normalizer\SessionOnlineFootprintCheckNormalizer::class,
        
        \Venne\OpenAPI\Model\SessionOnlineFootprintChecks::class => \Venne\OpenAPI\Normalizer\SessionOnlineFootprintChecksNormalizer::class,
        
        \Venne\OpenAPI\Model\SessionOnlineFootprintReport::class => \Venne\OpenAPI\Normalizer\SessionOnlineFootprintReportNormalizer::class,
        
        \Venne\OpenAPI\Model\SessionRisk::class => \Venne\OpenAPI\Normalizer\SessionRiskNormalizer::class,
        
        \Venne\OpenAPI\Model\RefereeSession::class => \Venne\OpenAPI\Normalizer\RefereeSessionNormalizer::class,
        
        \Venne\OpenAPI\Model\RefereeStep::class => \Venne\OpenAPI\Normalizer\RefereeStepNormalizer::class,
        
        \Venne\OpenAPI\Model\OfficialRecordsStepCheck::class => \Venne\OpenAPI\Normalizer\OfficialRecordsStepCheckNormalizer::class,
        
        \Venne\OpenAPI\Model\OfficialRecordsChecks::class => \Venne\OpenAPI\Normalizer\OfficialRecordsChecksNormalizer::class,
        
        \Venne\OpenAPI\Model\OfficialRecordsStep::class => \Venne\OpenAPI\Normalizer\OfficialRecordsStepNormalizer::class,
        
        \Venne\OpenAPI\Model\SessionSupportingDocumentDetails::class => \Venne\OpenAPI\Normalizer\SessionSupportingDocumentDetailsNormalizer::class,
        
        \Venne\OpenAPI\Model\DocumentFieldsCheck::class => \Venne\OpenAPI\Normalizer\DocumentFieldsCheckNormalizer::class,
        
        \Venne\OpenAPI\Model\SupportingDocumentChecks::class => \Venne\OpenAPI\Normalizer\SupportingDocumentChecksNormalizer::class,
        
        \Venne\OpenAPI\Model\SessionSupportingDocument::class => \Venne\OpenAPI\Normalizer\SessionSupportingDocumentNormalizer::class,
        
        \Venne\OpenAPI\Model\SupportingDocumentsStep::class => \Venne\OpenAPI\Normalizer\SupportingDocumentsStepNormalizer::class,
        
        \Venne\OpenAPI\Model\DigitalIdAddressStep::class => \Venne\OpenAPI\Normalizer\DigitalIdAddressStepNormalizer::class,
        
        \Venne\OpenAPI\Model\SessionChecks::class => \Venne\OpenAPI\Normalizer\SessionChecksNormalizer::class,
        
        \Venne\OpenAPI\Model\SessionAuditEntry::class => \Venne\OpenAPI\Normalizer\SessionAuditEntryNormalizer::class,
        
        \Venne\OpenAPI\Model\RetrieveSessionResponse::class => \Venne\OpenAPI\Normalizer\RetrieveSessionResponseNormalizer::class,
        
        \Venne\OpenAPI\Model\DeletedResponse::class => \Venne\OpenAPI\Normalizer\DeletedResponseNormalizer::class,
        
        \Venne\OpenAPI\Model\ListSessionsResponse::class => \Venne\OpenAPI\Normalizer\ListSessionsResponseNormalizer::class,
        
        \Venne\OpenAPI\Model\ReviewSessionRequest::class => \Venne\OpenAPI\Normalizer\ReviewSessionRequestNormalizer::class,
        
        \Venne\OpenAPI\Model\ShareSessionResponse::class => \Venne\OpenAPI\Normalizer\ShareSessionResponseNormalizer::class,
        
        \Venne\OpenAPI\Model\ShareSessionRequest::class => \Venne\OpenAPI\Normalizer\ShareSessionRequestNormalizer::class,
        
        \Venne\OpenAPI\Model\PublicAddressV2::class => \Venne\OpenAPI\Normalizer\PublicAddressV2Normalizer::class,
        
        \Venne\OpenAPI\Model\CheckResult::class => \Venne\OpenAPI\Normalizer\CheckResultNormalizer::class,
        
        \Venne\OpenAPI\Model\OfficialRecordsReport::class => \Venne\OpenAPI\Normalizer\OfficialRecordsReportNormalizer::class,
        
        \Venne\OpenAPI\Model\OfficialRecordsReportChecks::class => \Venne\OpenAPI\Normalizer\OfficialRecordsReportChecksNormalizer::class,
        
        \Venne\OpenAPI\Model\OnlineFootprintChecksAnyOf0::class => \Venne\OpenAPI\Normalizer\OnlineFootprintChecksAnyOf0Normalizer::class,
        
        \Venne\OpenAPI\Model\OnlineFootprintChecksAnyOf1::class => \Venne\OpenAPI\Normalizer\OnlineFootprintChecksAnyOf1Normalizer::class,
        
        \Venne\OpenAPI\Model\OnlineFootprintVerificationReport::class => \Venne\OpenAPI\Normalizer\OnlineFootprintVerificationReportNormalizer::class,
        
        \Venne\OpenAPI\Model\RecordAmlVerificationChecksCheckResult::class => \Venne\OpenAPI\Normalizer\RecordAmlVerificationChecksCheckResultNormalizer::class,
        
        \Venne\OpenAPI\Model\AmlVerificationReport::class => \Venne\OpenAPI\Normalizer\AmlVerificationReportNormalizer::class,
        
        \Venne\OpenAPI\Model\AdverseMediaRiskArticle::class => \Venne\OpenAPI\Normalizer\AdverseMediaRiskArticleNormalizer::class,
        
        \Venne\OpenAPI\Model\AdverseMediaRiskReport::class => \Venne\OpenAPI\Normalizer\AdverseMediaRiskReportNormalizer::class,
        
        \Venne\OpenAPI\Model\EnrichmentReports::class => \Venne\OpenAPI\Normalizer\EnrichmentReportsNormalizer::class,
        
        \Venne\OpenAPI\Model\RiskMetadata::class => \Venne\OpenAPI\Normalizer\RiskMetadataNormalizer::class,
        
        \Venne\OpenAPI\Model\RiskMetadataThresholds::class => \Venne\OpenAPI\Normalizer\RiskMetadataThresholdsNormalizer::class,
        
        \Venne\OpenAPI\Model\GetRiskResponse::class => \Venne\OpenAPI\Normalizer\GetRiskResponseNormalizer::class,
        
        \Venne\OpenAPI\Model\ApiErrorResponse::class => \Venne\OpenAPI\Normalizer\ApiErrorResponseNormalizer::class,
        
        \Venne\OpenAPI\Model\PublicAddress::class => \Venne\OpenAPI\Normalizer\PublicAddressNormalizer::class,
        
        \Venne\OpenAPI\Model\RiskCheckThresholds::class => \Venne\OpenAPI\Normalizer\RiskCheckThresholdsNormalizer::class,
        
        \Venne\OpenAPI\Model\OfficialRecordsCheckResult::class => \Venne\OpenAPI\Normalizer\OfficialRecordsCheckResultNormalizer::class,
        
        \Venne\OpenAPI\Model\RiskCheckOfficialRecordsChecks::class => \Venne\OpenAPI\Normalizer\RiskCheckOfficialRecordsChecksNormalizer::class,
        
        \Venne\OpenAPI\Model\RiskCheckOfficialRecordsReport::class => \Venne\OpenAPI\Normalizer\RiskCheckOfficialRecordsReportNormalizer::class,
        
        \Venne\OpenAPI\Model\AmlCheckResult::class => \Venne\OpenAPI\Normalizer\AmlCheckResultNormalizer::class,
        
        \Venne\OpenAPI\Model\RiskCheckAmlChecks::class => \Venne\OpenAPI\Normalizer\RiskCheckAmlChecksNormalizer::class,
        
        \Venne\OpenAPI\Model\RiskCheckAmlReport::class => \Venne\OpenAPI\Normalizer\RiskCheckAmlReportNormalizer::class,
        
        \Venne\OpenAPI\Model\RiskCheckAdverseMediaArticle::class => \Venne\OpenAPI\Normalizer\RiskCheckAdverseMediaArticleNormalizer::class,
        
        \Venne\OpenAPI\Model\RiskCheckAdverseMediaReport::class => \Venne\OpenAPI\Normalizer\RiskCheckAdverseMediaReportNormalizer::class,
        
        \Venne\OpenAPI\Model\RiskCheckEnrichmentReports::class => \Venne\OpenAPI\Normalizer\RiskCheckEnrichmentReportsNormalizer::class,
        
        \Venne\OpenAPI\Model\RiskCheckResponse::class => \Venne\OpenAPI\Normalizer\RiskCheckResponseNormalizer::class,
        
        \Venne\OpenAPI\Model\MonitoringParams::class => \Venne\OpenAPI\Normalizer\MonitoringParamsNormalizer::class,
        
        \Venne\OpenAPI\Model\ThresholdParams::class => \Venne\OpenAPI\Normalizer\ThresholdParamsNormalizer::class,
        
        \Venne\OpenAPI\Model\CheckRiskRequest::class => \Venne\OpenAPI\Normalizer\CheckRiskRequestNormalizer::class,
        
        \Venne\OpenAPI\Model\ListRiskChecksResponse::class => \Venne\OpenAPI\Normalizer\ListRiskChecksResponseNormalizer::class,
        
        \Venne\OpenAPI\Model\ShareRiskCheckResponse::class => \Venne\OpenAPI\Normalizer\ShareRiskCheckResponseNormalizer::class,
        
        \Venne\OpenAPI\Model\ShareRiskCheckRequest::class => \Venne\OpenAPI\Normalizer\ShareRiskCheckRequestNormalizer::class,
        
        \Venne\OpenAPI\Model\PostcodeAddress::class => \Venne\OpenAPI\Normalizer\PostcodeAddressNormalizer::class,
        
        \Venne\OpenAPI\Model\PostcodeResponse::class => \Venne\OpenAPI\Normalizer\PostcodeResponseNormalizer::class,
        
        \Venne\OpenAPI\Model\AuthenticateResponse::class => \Venne\OpenAPI\Normalizer\AuthenticateResponseNormalizer::class,
        
        \Venne\OpenAPI\Model\AuthenticateRequest::class => \Venne\OpenAPI\Normalizer\AuthenticateRequestNormalizer::class,
        
        \Venne\OpenAPI\Model\ArtefactResponse::class => \Venne\OpenAPI\Normalizer\ArtefactResponseNormalizer::class,
        
        \Venne\OpenAPI\Model\AlertDataset::class => \Venne\OpenAPI\Normalizer\AlertDatasetNormalizer::class,
        
        \Venne\OpenAPI\Model\AlertMatch::class => \Venne\OpenAPI\Normalizer\AlertMatchNormalizer::class,
        
        \Venne\OpenAPI\Model\AmlAlertResponse::class => \Venne\OpenAPI\Normalizer\AmlAlertResponseNormalizer::class,
        
        \Venne\OpenAPI\Model\FraudAlertResponse::class => \Venne\OpenAPI\Normalizer\FraudAlertResponseNormalizer::class,
        
        \Venne\OpenAPI\Model\ListAlertsResponse::class => \Venne\OpenAPI\Normalizer\ListAlertsResponseNormalizer::class,
        
        \Venne\OpenAPI\Model\AccountMonitoring::class => \Venne\OpenAPI\Normalizer\AccountMonitoringNormalizer::class,
        
        \Venne\OpenAPI\Model\AccountBlockDetails::class => \Venne\OpenAPI\Normalizer\AccountBlockDetailsNormalizer::class,
        
        \Venne\OpenAPI\Model\AccountResponse::class => \Venne\OpenAPI\Normalizer\AccountResponseNormalizer::class,
        
        \Venne\OpenAPI\Model\CreateAccountRequest::class => \Venne\OpenAPI\Normalizer\CreateAccountRequestNormalizer::class,
        
        \Venne\OpenAPI\Model\UpdateAccountRequest::class => \Venne\OpenAPI\Normalizer\UpdateAccountRequestNormalizer::class,
        
        \Venne\OpenAPI\Model\ListAccountsResponse::class => \Venne\OpenAPI\Normalizer\ListAccountsResponseNormalizer::class,
        
        \Venne\OpenAPI\Model\BlockAccountRequest::class => \Venne\OpenAPI\Normalizer\BlockAccountRequestNormalizer::class,
        
        \Venne\OpenAPI\Model\MonitorAccountRequest::class => \Venne\OpenAPI\Normalizer\MonitorAccountRequestNormalizer::class,
        
        \Venne\OpenAPI\Model\ArtefactsPostBody::class => \Venne\OpenAPI\Normalizer\ArtefactsPostBodyNormalizer::class,
        
        \Jane\Component\JsonSchemaRuntime\Reference::class => \Venne\OpenAPI\Runtime\Normalizer\ReferenceNormalizer::class,
    ], $normalizersCache = [];
    public function setNormalizer(NormalizerInterface $normalizer): void
    {
        $this->normalizer = $normalizer;
        $this->normalizersCache = [];
    }
    public function setDenormalizer(DenormalizerInterface $denormalizer): void
    {
        $this->denormalizer = $denormalizer;
        $this->normalizersCache = [];
    }
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return array_key_exists($type, $this->normalizers);
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && array_key_exists(get_class($data), $this->normalizers);
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $normalizerClass = $this->normalizers[get_class($data)];
        $normalizer = $this->getNormalizer($normalizerClass);
        return $normalizer->normalize($data, $format, $context);
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $denormalizerClass = $this->normalizers[$type];
        $denormalizer = $this->getNormalizer($denormalizerClass);
        return $denormalizer->denormalize($data, $type, $format, $context);
    }
    private function getNormalizer(string $normalizerClass)
    {
        return $this->normalizersCache[$normalizerClass] ?? $this->initNormalizer($normalizerClass);
    }
    private function initNormalizer(string $normalizerClass)
    {
        $normalizer = match ($normalizerClass) {
            \Venne\OpenAPI\Normalizer\CreateSessionResponseNormalizer::class => new \Venne\OpenAPI\Normalizer\CreateSessionResponseNormalizer(),
            \Venne\OpenAPI\Normalizer\HttpErrorBodyNormalizer::class => new \Venne\OpenAPI\Normalizer\HttpErrorBodyNormalizer(),
            \Venne\OpenAPI\Normalizer\AddressParamsNormalizer::class => new \Venne\OpenAPI\Normalizer\AddressParamsNormalizer(),
            \Venne\OpenAPI\Normalizer\SessionRedirectUrlsNormalizer::class => new \Venne\OpenAPI\Normalizer\SessionRedirectUrlsNormalizer(),
            \Venne\OpenAPI\Normalizer\CreateSessionRequestNormalizer::class => new \Venne\OpenAPI\Normalizer\CreateSessionRequestNormalizer(),
            \Venne\OpenAPI\Normalizer\SessionAddressNormalizer::class => new \Venne\OpenAPI\Normalizer\SessionAddressNormalizer(),
            \Venne\OpenAPI\Normalizer\SessionPersonDetailsNormalizer::class => new \Venne\OpenAPI\Normalizer\SessionPersonDetailsNormalizer(),
            \Venne\OpenAPI\Normalizer\RetrieveSessionRedirectUrlsNormalizer::class => new \Venne\OpenAPI\Normalizer\RetrieveSessionRedirectUrlsNormalizer(),
            \Venne\OpenAPI\Normalizer\SessionCertifiedDetailsNormalizer::class => new \Venne\OpenAPI\Normalizer\SessionCertifiedDetailsNormalizer(),
            \Venne\OpenAPI\Normalizer\ContactDetailNormalizer::class => new \Venne\OpenAPI\Normalizer\ContactDetailNormalizer(),
            \Venne\OpenAPI\Normalizer\ContactStepNormalizer::class => new \Venne\OpenAPI\Normalizer\ContactStepNormalizer(),
            \Venne\OpenAPI\Normalizer\DocumentFilesNormalizer::class => new \Venne\OpenAPI\Normalizer\DocumentFilesNormalizer(),
            \Venne\OpenAPI\Normalizer\PhotoIdDocumentNormalizer::class => new \Venne\OpenAPI\Normalizer\PhotoIdDocumentNormalizer(),
            \Venne\OpenAPI\Normalizer\SessionCheckNormalizer::class => new \Venne\OpenAPI\Normalizer\SessionCheckNormalizer(),
            \Venne\OpenAPI\Normalizer\IssuingCountryCheckNormalizer::class => new \Venne\OpenAPI\Normalizer\IssuingCountryCheckNormalizer(),
            \Venne\OpenAPI\Normalizer\DocumentRecognisedCheckNormalizer::class => new \Venne\OpenAPI\Normalizer\DocumentRecognisedCheckNormalizer(),
            \Venne\OpenAPI\Normalizer\NotSampleCheckNormalizer::class => new \Venne\OpenAPI\Normalizer\NotSampleCheckNormalizer(),
            \Venne\OpenAPI\Normalizer\NotTamperedCheckNormalizer::class => new \Venne\OpenAPI\Normalizer\NotTamperedCheckNormalizer(),
            \Venne\OpenAPI\Normalizer\NotExpiredCheckNormalizer::class => new \Venne\OpenAPI\Normalizer\NotExpiredCheckNormalizer(),
            \Venne\OpenAPI\Normalizer\NameMatchCheckNormalizer::class => new \Venne\OpenAPI\Normalizer\NameMatchCheckNormalizer(),
            \Venne\OpenAPI\Normalizer\SecurityFeaturesCheckNormalizer::class => new \Venne\OpenAPI\Normalizer\SecurityFeaturesCheckNormalizer(),
            \Venne\OpenAPI\Normalizer\IssuerRecordCheckNormalizer::class => new \Venne\OpenAPI\Normalizer\IssuerRecordCheckNormalizer(),
            \Venne\OpenAPI\Normalizer\PhotoIdStepChecksNormalizer::class => new \Venne\OpenAPI\Normalizer\PhotoIdStepChecksNormalizer(),
            \Venne\OpenAPI\Normalizer\PhotoIdStepNormalizer::class => new \Venne\OpenAPI\Normalizer\PhotoIdStepNormalizer(),
            \Venne\OpenAPI\Normalizer\DigitalIdFilesNormalizer::class => new \Venne\OpenAPI\Normalizer\DigitalIdFilesNormalizer(),
            \Venne\OpenAPI\Normalizer\EvisaWorkConditionsNormalizer::class => new \Venne\OpenAPI\Normalizer\EvisaWorkConditionsNormalizer(),
            \Venne\OpenAPI\Normalizer\DigitalIdDocumentNormalizer::class => new \Venne\OpenAPI\Normalizer\DigitalIdDocumentNormalizer(),
            \Venne\OpenAPI\Normalizer\RecordFoundCheckNormalizer::class => new \Venne\OpenAPI\Normalizer\RecordFoundCheckNormalizer(),
            \Venne\OpenAPI\Normalizer\ValidFromCheckNormalizer::class => new \Venne\OpenAPI\Normalizer\ValidFromCheckNormalizer(),
            \Venne\OpenAPI\Normalizer\DigitalIdStepChecksNormalizer::class => new \Venne\OpenAPI\Normalizer\DigitalIdStepChecksNormalizer(),
            \Venne\OpenAPI\Normalizer\DigitalIdStepNormalizer::class => new \Venne\OpenAPI\Normalizer\DigitalIdStepNormalizer(),
            \Venne\OpenAPI\Normalizer\RefereeChecksNormalizer::class => new \Venne\OpenAPI\Normalizer\RefereeChecksNormalizer(),
            \Venne\OpenAPI\Normalizer\RefereeConfirmationStepNormalizer::class => new \Venne\OpenAPI\Normalizer\RefereeConfirmationStepNormalizer(),
            \Venne\OpenAPI\Normalizer\LivenessChecksNormalizer::class => new \Venne\OpenAPI\Normalizer\LivenessChecksNormalizer(),
            \Venne\OpenAPI\Normalizer\LivenessStepNormalizer::class => new \Venne\OpenAPI\Normalizer\LivenessStepNormalizer(),
            \Venne\OpenAPI\Normalizer\RefereeSessionChecksNormalizer::class => new \Venne\OpenAPI\Normalizer\RefereeSessionChecksNormalizer(),
            \Venne\OpenAPI\Normalizer\SessionAmlDatasetNormalizer::class => new \Venne\OpenAPI\Normalizer\SessionAmlDatasetNormalizer(),
            \Venne\OpenAPI\Normalizer\SessionAmlMatchNormalizer::class => new \Venne\OpenAPI\Normalizer\SessionAmlMatchNormalizer(),
            \Venne\OpenAPI\Normalizer\SessionAmlCheckNormalizer::class => new \Venne\OpenAPI\Normalizer\SessionAmlCheckNormalizer(),
            \Venne\OpenAPI\Normalizer\SessionAmlChecksNormalizer::class => new \Venne\OpenAPI\Normalizer\SessionAmlChecksNormalizer(),
            \Venne\OpenAPI\Normalizer\SessionAmlReportNormalizer::class => new \Venne\OpenAPI\Normalizer\SessionAmlReportNormalizer(),
            \Venne\OpenAPI\Normalizer\SessionOnlineFootprintCheckNormalizer::class => new \Venne\OpenAPI\Normalizer\SessionOnlineFootprintCheckNormalizer(),
            \Venne\OpenAPI\Normalizer\SessionOnlineFootprintChecksNormalizer::class => new \Venne\OpenAPI\Normalizer\SessionOnlineFootprintChecksNormalizer(),
            \Venne\OpenAPI\Normalizer\SessionOnlineFootprintReportNormalizer::class => new \Venne\OpenAPI\Normalizer\SessionOnlineFootprintReportNormalizer(),
            \Venne\OpenAPI\Normalizer\SessionRiskNormalizer::class => new \Venne\OpenAPI\Normalizer\SessionRiskNormalizer(),
            \Venne\OpenAPI\Normalizer\RefereeSessionNormalizer::class => new \Venne\OpenAPI\Normalizer\RefereeSessionNormalizer(),
            \Venne\OpenAPI\Normalizer\RefereeStepNormalizer::class => new \Venne\OpenAPI\Normalizer\RefereeStepNormalizer(),
            \Venne\OpenAPI\Normalizer\OfficialRecordsStepCheckNormalizer::class => new \Venne\OpenAPI\Normalizer\OfficialRecordsStepCheckNormalizer(),
            \Venne\OpenAPI\Normalizer\OfficialRecordsChecksNormalizer::class => new \Venne\OpenAPI\Normalizer\OfficialRecordsChecksNormalizer(),
            \Venne\OpenAPI\Normalizer\OfficialRecordsStepNormalizer::class => new \Venne\OpenAPI\Normalizer\OfficialRecordsStepNormalizer(),
            \Venne\OpenAPI\Normalizer\SessionSupportingDocumentDetailsNormalizer::class => new \Venne\OpenAPI\Normalizer\SessionSupportingDocumentDetailsNormalizer(),
            \Venne\OpenAPI\Normalizer\DocumentFieldsCheckNormalizer::class => new \Venne\OpenAPI\Normalizer\DocumentFieldsCheckNormalizer(),
            \Venne\OpenAPI\Normalizer\SupportingDocumentChecksNormalizer::class => new \Venne\OpenAPI\Normalizer\SupportingDocumentChecksNormalizer(),
            \Venne\OpenAPI\Normalizer\SessionSupportingDocumentNormalizer::class => new \Venne\OpenAPI\Normalizer\SessionSupportingDocumentNormalizer(),
            \Venne\OpenAPI\Normalizer\SupportingDocumentsStepNormalizer::class => new \Venne\OpenAPI\Normalizer\SupportingDocumentsStepNormalizer(),
            \Venne\OpenAPI\Normalizer\DigitalIdAddressStepNormalizer::class => new \Venne\OpenAPI\Normalizer\DigitalIdAddressStepNormalizer(),
            \Venne\OpenAPI\Normalizer\SessionChecksNormalizer::class => new \Venne\OpenAPI\Normalizer\SessionChecksNormalizer(),
            \Venne\OpenAPI\Normalizer\SessionAuditEntryNormalizer::class => new \Venne\OpenAPI\Normalizer\SessionAuditEntryNormalizer(),
            \Venne\OpenAPI\Normalizer\RetrieveSessionResponseNormalizer::class => new \Venne\OpenAPI\Normalizer\RetrieveSessionResponseNormalizer(),
            \Venne\OpenAPI\Normalizer\DeletedResponseNormalizer::class => new \Venne\OpenAPI\Normalizer\DeletedResponseNormalizer(),
            \Venne\OpenAPI\Normalizer\ListSessionsResponseNormalizer::class => new \Venne\OpenAPI\Normalizer\ListSessionsResponseNormalizer(),
            \Venne\OpenAPI\Normalizer\ReviewSessionRequestNormalizer::class => new \Venne\OpenAPI\Normalizer\ReviewSessionRequestNormalizer(),
            \Venne\OpenAPI\Normalizer\ShareSessionResponseNormalizer::class => new \Venne\OpenAPI\Normalizer\ShareSessionResponseNormalizer(),
            \Venne\OpenAPI\Normalizer\ShareSessionRequestNormalizer::class => new \Venne\OpenAPI\Normalizer\ShareSessionRequestNormalizer(),
            \Venne\OpenAPI\Normalizer\PublicAddressV2Normalizer::class => new \Venne\OpenAPI\Normalizer\PublicAddressV2Normalizer(),
            \Venne\OpenAPI\Normalizer\CheckResultNormalizer::class => new \Venne\OpenAPI\Normalizer\CheckResultNormalizer(),
            \Venne\OpenAPI\Normalizer\OfficialRecordsReportNormalizer::class => new \Venne\OpenAPI\Normalizer\OfficialRecordsReportNormalizer(),
            \Venne\OpenAPI\Normalizer\OfficialRecordsReportChecksNormalizer::class => new \Venne\OpenAPI\Normalizer\OfficialRecordsReportChecksNormalizer(),
            \Venne\OpenAPI\Normalizer\OnlineFootprintChecksAnyOf0Normalizer::class => new \Venne\OpenAPI\Normalizer\OnlineFootprintChecksAnyOf0Normalizer(),
            \Venne\OpenAPI\Normalizer\OnlineFootprintChecksAnyOf1Normalizer::class => new \Venne\OpenAPI\Normalizer\OnlineFootprintChecksAnyOf1Normalizer(),
            \Venne\OpenAPI\Normalizer\OnlineFootprintVerificationReportNormalizer::class => new \Venne\OpenAPI\Normalizer\OnlineFootprintVerificationReportNormalizer(),
            \Venne\OpenAPI\Normalizer\RecordAmlVerificationChecksCheckResultNormalizer::class => new \Venne\OpenAPI\Normalizer\RecordAmlVerificationChecksCheckResultNormalizer(),
            \Venne\OpenAPI\Normalizer\AmlVerificationReportNormalizer::class => new \Venne\OpenAPI\Normalizer\AmlVerificationReportNormalizer(),
            \Venne\OpenAPI\Normalizer\AdverseMediaRiskArticleNormalizer::class => new \Venne\OpenAPI\Normalizer\AdverseMediaRiskArticleNormalizer(),
            \Venne\OpenAPI\Normalizer\AdverseMediaRiskReportNormalizer::class => new \Venne\OpenAPI\Normalizer\AdverseMediaRiskReportNormalizer(),
            \Venne\OpenAPI\Normalizer\EnrichmentReportsNormalizer::class => new \Venne\OpenAPI\Normalizer\EnrichmentReportsNormalizer(),
            \Venne\OpenAPI\Normalizer\RiskMetadataNormalizer::class => new \Venne\OpenAPI\Normalizer\RiskMetadataNormalizer(),
            \Venne\OpenAPI\Normalizer\RiskMetadataThresholdsNormalizer::class => new \Venne\OpenAPI\Normalizer\RiskMetadataThresholdsNormalizer(),
            \Venne\OpenAPI\Normalizer\GetRiskResponseNormalizer::class => new \Venne\OpenAPI\Normalizer\GetRiskResponseNormalizer(),
            \Venne\OpenAPI\Normalizer\ApiErrorResponseNormalizer::class => new \Venne\OpenAPI\Normalizer\ApiErrorResponseNormalizer(),
            \Venne\OpenAPI\Normalizer\PublicAddressNormalizer::class => new \Venne\OpenAPI\Normalizer\PublicAddressNormalizer(),
            \Venne\OpenAPI\Normalizer\RiskCheckThresholdsNormalizer::class => new \Venne\OpenAPI\Normalizer\RiskCheckThresholdsNormalizer(),
            \Venne\OpenAPI\Normalizer\OfficialRecordsCheckResultNormalizer::class => new \Venne\OpenAPI\Normalizer\OfficialRecordsCheckResultNormalizer(),
            \Venne\OpenAPI\Normalizer\RiskCheckOfficialRecordsChecksNormalizer::class => new \Venne\OpenAPI\Normalizer\RiskCheckOfficialRecordsChecksNormalizer(),
            \Venne\OpenAPI\Normalizer\RiskCheckOfficialRecordsReportNormalizer::class => new \Venne\OpenAPI\Normalizer\RiskCheckOfficialRecordsReportNormalizer(),
            \Venne\OpenAPI\Normalizer\AmlCheckResultNormalizer::class => new \Venne\OpenAPI\Normalizer\AmlCheckResultNormalizer(),
            \Venne\OpenAPI\Normalizer\RiskCheckAmlChecksNormalizer::class => new \Venne\OpenAPI\Normalizer\RiskCheckAmlChecksNormalizer(),
            \Venne\OpenAPI\Normalizer\RiskCheckAmlReportNormalizer::class => new \Venne\OpenAPI\Normalizer\RiskCheckAmlReportNormalizer(),
            \Venne\OpenAPI\Normalizer\RiskCheckAdverseMediaArticleNormalizer::class => new \Venne\OpenAPI\Normalizer\RiskCheckAdverseMediaArticleNormalizer(),
            \Venne\OpenAPI\Normalizer\RiskCheckAdverseMediaReportNormalizer::class => new \Venne\OpenAPI\Normalizer\RiskCheckAdverseMediaReportNormalizer(),
            \Venne\OpenAPI\Normalizer\RiskCheckEnrichmentReportsNormalizer::class => new \Venne\OpenAPI\Normalizer\RiskCheckEnrichmentReportsNormalizer(),
            \Venne\OpenAPI\Normalizer\RiskCheckResponseNormalizer::class => new \Venne\OpenAPI\Normalizer\RiskCheckResponseNormalizer(),
            \Venne\OpenAPI\Normalizer\MonitoringParamsNormalizer::class => new \Venne\OpenAPI\Normalizer\MonitoringParamsNormalizer(),
            \Venne\OpenAPI\Normalizer\ThresholdParamsNormalizer::class => new \Venne\OpenAPI\Normalizer\ThresholdParamsNormalizer(),
            \Venne\OpenAPI\Normalizer\CheckRiskRequestNormalizer::class => new \Venne\OpenAPI\Normalizer\CheckRiskRequestNormalizer(),
            \Venne\OpenAPI\Normalizer\ListRiskChecksResponseNormalizer::class => new \Venne\OpenAPI\Normalizer\ListRiskChecksResponseNormalizer(),
            \Venne\OpenAPI\Normalizer\ShareRiskCheckResponseNormalizer::class => new \Venne\OpenAPI\Normalizer\ShareRiskCheckResponseNormalizer(),
            \Venne\OpenAPI\Normalizer\ShareRiskCheckRequestNormalizer::class => new \Venne\OpenAPI\Normalizer\ShareRiskCheckRequestNormalizer(),
            \Venne\OpenAPI\Normalizer\PostcodeAddressNormalizer::class => new \Venne\OpenAPI\Normalizer\PostcodeAddressNormalizer(),
            \Venne\OpenAPI\Normalizer\PostcodeResponseNormalizer::class => new \Venne\OpenAPI\Normalizer\PostcodeResponseNormalizer(),
            \Venne\OpenAPI\Normalizer\AuthenticateResponseNormalizer::class => new \Venne\OpenAPI\Normalizer\AuthenticateResponseNormalizer(),
            \Venne\OpenAPI\Normalizer\AuthenticateRequestNormalizer::class => new \Venne\OpenAPI\Normalizer\AuthenticateRequestNormalizer(),
            \Venne\OpenAPI\Normalizer\ArtefactResponseNormalizer::class => new \Venne\OpenAPI\Normalizer\ArtefactResponseNormalizer(),
            \Venne\OpenAPI\Normalizer\AlertDatasetNormalizer::class => new \Venne\OpenAPI\Normalizer\AlertDatasetNormalizer(),
            \Venne\OpenAPI\Normalizer\AlertMatchNormalizer::class => new \Venne\OpenAPI\Normalizer\AlertMatchNormalizer(),
            \Venne\OpenAPI\Normalizer\AmlAlertResponseNormalizer::class => new \Venne\OpenAPI\Normalizer\AmlAlertResponseNormalizer(),
            \Venne\OpenAPI\Normalizer\FraudAlertResponseNormalizer::class => new \Venne\OpenAPI\Normalizer\FraudAlertResponseNormalizer(),
            \Venne\OpenAPI\Normalizer\ListAlertsResponseNormalizer::class => new \Venne\OpenAPI\Normalizer\ListAlertsResponseNormalizer(),
            \Venne\OpenAPI\Normalizer\AccountMonitoringNormalizer::class => new \Venne\OpenAPI\Normalizer\AccountMonitoringNormalizer(),
            \Venne\OpenAPI\Normalizer\AccountBlockDetailsNormalizer::class => new \Venne\OpenAPI\Normalizer\AccountBlockDetailsNormalizer(),
            \Venne\OpenAPI\Normalizer\AccountResponseNormalizer::class => new \Venne\OpenAPI\Normalizer\AccountResponseNormalizer(),
            \Venne\OpenAPI\Normalizer\CreateAccountRequestNormalizer::class => new \Venne\OpenAPI\Normalizer\CreateAccountRequestNormalizer(),
            \Venne\OpenAPI\Normalizer\UpdateAccountRequestNormalizer::class => new \Venne\OpenAPI\Normalizer\UpdateAccountRequestNormalizer(),
            \Venne\OpenAPI\Normalizer\ListAccountsResponseNormalizer::class => new \Venne\OpenAPI\Normalizer\ListAccountsResponseNormalizer(),
            \Venne\OpenAPI\Normalizer\BlockAccountRequestNormalizer::class => new \Venne\OpenAPI\Normalizer\BlockAccountRequestNormalizer(),
            \Venne\OpenAPI\Normalizer\MonitorAccountRequestNormalizer::class => new \Venne\OpenAPI\Normalizer\MonitorAccountRequestNormalizer(),
            \Venne\OpenAPI\Normalizer\ArtefactsPostBodyNormalizer::class => new \Venne\OpenAPI\Normalizer\ArtefactsPostBodyNormalizer(),
            \Venne\OpenAPI\Runtime\Normalizer\ReferenceNormalizer::class => new \Venne\OpenAPI\Runtime\Normalizer\ReferenceNormalizer(),
            default => throw new \InvalidArgumentException('Unknown normalizer class: ' . $normalizerClass),
        };
        if ($normalizer instanceof \Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface) {
            $normalizer->setNormalizer($this->normalizer);
        }
        if ($normalizer instanceof \Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface) {
            $normalizer->setDenormalizer($this->denormalizer);
        }
        $this->normalizersCache[$normalizerClass] = $normalizer;
        return $normalizer;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return array_combine(array_keys($this->normalizers), array_fill(0, count($this->normalizers), false));
    }
}