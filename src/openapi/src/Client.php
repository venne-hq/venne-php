<?php

namespace Venne\OpenAPI;

class Client extends \Venne\OpenAPI\Runtime\Client\Client
{
    /**
     * List verification sessions
     *
     * Lists your verification sessions, newest first, leaving out erased ones.
     * Filters can be combined.
     * Returns a dictionary with a `data` property that contains up to `limit` verification sessions. To get the next page, send `next_cursor` as `cursor`. See [Pagination](/pagination).
     * @param array{
     *    "account_id"?: string, //Only return sessions for this account. The ID of the account, prefixed with `acc_`.
     *    "flow_id"?: string, //Only return sessions for this flow. The ID of the flow.
     *    "reference_id"?: string, //Only return sessions with this `reference_id`.
     *    "status"?: string, //Only return sessions with this `status`.
     *    "created_at[gte]"?: string, //Only return sessions created at or after this time, in ISO 8601 with a time zone.
     *    "created_at[lt]"?: string, //Only return sessions created before this time, in ISO 8601 with a time zone.
     *    "limit"?: int|float, //A limit on the number of sessions to return, between 1 and 100. Defaults to 10.
     *    "cursor"?: string, //The `next_cursor` from the page before. Leave it out for the first page.
     * } $queryParameters
     * @throws \Venne\OpenAPI\Exception\ListVerificationSessionsUnauthorizedException
     * @throws \Venne\OpenAPI\Exception\ListVerificationSessionsForbiddenException
     * @throws \Venne\OpenAPI\Exception\ListVerificationSessionsConflictException
     * @throws \Venne\OpenAPI\Exception\ListVerificationSessionsUnprocessableEntityException
     * @throws \Venne\OpenAPI\Exception\ListVerificationSessionsTooManyRequestsException
     * @throws \Venne\OpenAPI\Exception\ListVerificationSessionsServiceUnavailableException
     * @throws \Venne\OpenAPI\Exception\BadResponseException
     *
     * @return \Venne\OpenAPI\Model\ListSessionsResponse
     */
    public function listVerificationSessions(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Venne\OpenAPI\Endpoint\ListVerificationSessions($queryParameters));
    }
    /**
     * Create a verification session
     *
     * Creates a verification session, a hosted page where a person completes one of your flows.
     * | Send | For |
     * |---|---|
     * | `account_id` | Someone you've checked before. The session uses the account's details. To change them, use [Update an account](/api/v2/update-account). |
     * | `email` | Someone new. Add `first_name`, `last_name` and `date_of_birth` if you have them, and the person's evidence is checked against them. |
     * Returns the verification session. Send the person to its `url`. A closed account can't start a session. [Reopen it](/api/v2/reopen-account) first.
     * A person can have one session at a time per flow. A session stops counting once it has a result or expires. To start again sooner, [cancel it](/api/v2/cancel-verification-session) first.
     * ### Accounts
     * Every session belongs to an account. A session you create with `account_id` belongs to that account.
     * For someone new, Venne creates an account from the details you send, which you use to check their risk, monitor them and verify them again. When they finish, any detail the account is missing is filled in from their verified evidence, including their face. Details already on the account don't change.
     * Use the session's `account_id` for the person's later sessions. A session without it creates another account.
     * ### Branding
     * A session shows the flow's team name and logo. To change them for this session, send `team_name` or `logo_id`. Both need custom branding on your plan.
     * ### Sandbox
     * A sandbox secret key needs a sandbox flow. Create one in your sandbox dashboard and send its ID. A tag on `email` decides how the session ends. See [Sandbox mode](/sandbox#verification-sessions).
     * @param \Venne\OpenAPI\Model\CreateSessionRequest $requestBody
     * @throws \Venne\OpenAPI\Exception\CreateVerificationSessionUnauthorizedException
     * @throws \Venne\OpenAPI\Exception\CreateVerificationSessionForbiddenException
     * @throws \Venne\OpenAPI\Exception\CreateVerificationSessionMethodNotAllowedException
     * @throws \Venne\OpenAPI\Exception\CreateVerificationSessionConflictException
     * @throws \Venne\OpenAPI\Exception\CreateVerificationSessionRequestEntityTooLargeException
     * @throws \Venne\OpenAPI\Exception\CreateVerificationSessionUnprocessableEntityException
     * @throws \Venne\OpenAPI\Exception\CreateVerificationSessionTooManyRequestsException
     * @throws \Venne\OpenAPI\Exception\CreateVerificationSessionServiceUnavailableException
     * @throws \Venne\OpenAPI\Exception\BadResponseException
     *
     * @return \Venne\OpenAPI\Model\CreateSessionResponse
     */
    public function createVerificationSession(\Venne\OpenAPI\Model\CreateSessionRequest $requestBody)
    {
        return $this->executeEndpoint(new \Venne\OpenAPI\Endpoint\CreateVerificationSession($requestBody));
    }
    /**
     * Retrieve a verification session
     *
     * Retrieves the details of a verification session you created.
     * Returns the verification session. An erased session returns its `id` with `deleted` set to `true`.
     * @param string $id The ID of the verification session, prefixed with `vs_`.
     * @throws \Venne\OpenAPI\Exception\GetVerificationSessionUnauthorizedException
     * @throws \Venne\OpenAPI\Exception\GetVerificationSessionForbiddenException
     * @throws \Venne\OpenAPI\Exception\GetVerificationSessionNotFoundException
     * @throws \Venne\OpenAPI\Exception\GetVerificationSessionTooManyRequestsException
     * @throws \Venne\OpenAPI\Exception\GetVerificationSessionServiceUnavailableException
     * @throws \Venne\OpenAPI\Exception\BadResponseException
     *
     * @return \Venne\OpenAPI\Model\RetrieveSessionResponse
     */
    public function getVerificationSession(string $id)
    {
        return $this->executeEndpoint(new \Venne\OpenAPI\Endpoint\GetVerificationSession($id));
    }
    /**
     * Cancel a verification session
     *
     * Cancels a verification session, so the person can no longer complete it.
     * Returns the cancelled verification session. Only a session that's `IN_PROGRESS` or `EXPIRED` can be cancelled.
     * @param string $id The ID of the verification session, prefixed with `vs_`.
     * @throws \Venne\OpenAPI\Exception\CancelVerificationSessionUnauthorizedException
     * @throws \Venne\OpenAPI\Exception\CancelVerificationSessionForbiddenException
     * @throws \Venne\OpenAPI\Exception\CancelVerificationSessionNotFoundException
     * @throws \Venne\OpenAPI\Exception\CancelVerificationSessionMethodNotAllowedException
     * @throws \Venne\OpenAPI\Exception\CancelVerificationSessionConflictException
     * @throws \Venne\OpenAPI\Exception\CancelVerificationSessionUnprocessableEntityException
     * @throws \Venne\OpenAPI\Exception\CancelVerificationSessionTooManyRequestsException
     * @throws \Venne\OpenAPI\Exception\CancelVerificationSessionServiceUnavailableException
     * @throws \Venne\OpenAPI\Exception\BadResponseException
     *
     * @return \Venne\OpenAPI\Model\RetrieveSessionResponse
     */
    public function cancelVerificationSession(string $id)
    {
        return $this->executeEndpoint(new \Venne\OpenAPI\Endpoint\CancelVerificationSession($id));
    }
    /**
     * Review a verification session
     *
     * Records your team's decision on a verification session in `REVIEW`.
     * Returns the verification session, with your decision in `review_outcome`. Only a session in `REVIEW` can be reviewed, and a decision can't be changed.
     * @param string $id The ID of the verification session, prefixed with `vs_`.
     * @param \Venne\OpenAPI\Model\ReviewSessionRequest $requestBody
     * @throws \Venne\OpenAPI\Exception\ReviewVerificationSessionUnauthorizedException
     * @throws \Venne\OpenAPI\Exception\ReviewVerificationSessionForbiddenException
     * @throws \Venne\OpenAPI\Exception\ReviewVerificationSessionNotFoundException
     * @throws \Venne\OpenAPI\Exception\ReviewVerificationSessionMethodNotAllowedException
     * @throws \Venne\OpenAPI\Exception\ReviewVerificationSessionConflictException
     * @throws \Venne\OpenAPI\Exception\ReviewVerificationSessionUnprocessableEntityException
     * @throws \Venne\OpenAPI\Exception\ReviewVerificationSessionTooManyRequestsException
     * @throws \Venne\OpenAPI\Exception\ReviewVerificationSessionServiceUnavailableException
     * @throws \Venne\OpenAPI\Exception\BadResponseException
     *
     * @return \Venne\OpenAPI\Model\RetrieveSessionResponse
     */
    public function reviewVerificationSession(string $id, \Venne\OpenAPI\Model\ReviewSessionRequest $requestBody)
    {
        return $this->executeEndpoint(new \Venne\OpenAPI\Endpoint\ReviewVerificationSession($id, $requestBody));
    }
    /**
     * Restart a verification session
     *
     * Restarts a verification session from the beginning, so the person can go through the flow again.
     * Returns the restarted verification session. Venne emails the person a link to start again. A session that's verified, cancelled, blocked or reviewed can't be restarted.
     * @param string $id The ID of the verification session, prefixed with `vs_`.
     * @throws \Venne\OpenAPI\Exception\RestartVerificationSessionUnauthorizedException
     * @throws \Venne\OpenAPI\Exception\RestartVerificationSessionForbiddenException
     * @throws \Venne\OpenAPI\Exception\RestartVerificationSessionNotFoundException
     * @throws \Venne\OpenAPI\Exception\RestartVerificationSessionMethodNotAllowedException
     * @throws \Venne\OpenAPI\Exception\RestartVerificationSessionConflictException
     * @throws \Venne\OpenAPI\Exception\RestartVerificationSessionUnprocessableEntityException
     * @throws \Venne\OpenAPI\Exception\RestartVerificationSessionTooManyRequestsException
     * @throws \Venne\OpenAPI\Exception\RestartVerificationSessionServiceUnavailableException
     * @throws \Venne\OpenAPI\Exception\BadResponseException
     *
     * @return \Venne\OpenAPI\Model\RetrieveSessionResponse
     */
    public function restartVerificationSession(string $id)
    {
        return $this->executeEndpoint(new \Venne\OpenAPI\Endpoint\RestartVerificationSession($id));
    }
    /**
     * Share a verification session
     *
     * Creates a link to a verification session's results page.
     * Anyone with the link can open it without signing in, until `expires_at` or until the session is erased.
     * Returns the share link.
     * @param string $id The ID of the verification session, prefixed with `vs_`.
     * @param null|\Venne\OpenAPI\Model\ShareSessionRequest $requestBody
     * @throws \Venne\OpenAPI\Exception\ShareVerificationSessionUnauthorizedException
     * @throws \Venne\OpenAPI\Exception\ShareVerificationSessionForbiddenException
     * @throws \Venne\OpenAPI\Exception\ShareVerificationSessionNotFoundException
     * @throws \Venne\OpenAPI\Exception\ShareVerificationSessionMethodNotAllowedException
     * @throws \Venne\OpenAPI\Exception\ShareVerificationSessionRequestEntityTooLargeException
     * @throws \Venne\OpenAPI\Exception\ShareVerificationSessionUnprocessableEntityException
     * @throws \Venne\OpenAPI\Exception\ShareVerificationSessionTooManyRequestsException
     * @throws \Venne\OpenAPI\Exception\ShareVerificationSessionServiceUnavailableException
     * @throws \Venne\OpenAPI\Exception\BadResponseException
     *
     * @return \Venne\OpenAPI\Model\ShareSessionResponse
     */
    public function shareVerificationSession(string $id, ?\Venne\OpenAPI\Model\ShareSessionRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Venne\OpenAPI\Endpoint\ShareVerificationSession($id, $requestBody));
    }
    /**
     * List risk checks
     *
     * Lists the risk checks you made with [Create a risk check](/api/v2/create-risk-check), newest first, leaving out erased ones.
     * Filters can be combined.
     * Returns a dictionary with a `data` property that contains up to `limit` risk checks. To get the next page, send `next_cursor` as `cursor`. See [Pagination](/pagination).
     * @param array{
     *    "account_id"?: string, //Only return risk checks run on this account. The ID of the account, prefixed with `acc_`.
     *    "batch_id"?: string, //Only return risk checks created by this batch. The ID of the batch, prefixed with `rcb_`.
     *    "reference_id"?: string, //Only return risk checks with this `reference_id`.
     *    "recommendation"?: string, //Only return risk checks with this `recommendation`.
     *    "created_at[gte]"?: string, //Only return risk checks created at or after this time, in ISO 8601 with a time zone.
     *    "created_at[lt]"?: string, //Only return risk checks created before this time, in ISO 8601 with a time zone.
     *    "limit"?: int|float, //A limit on the number of risk checks to return, between 1 and 100. Defaults to 10.
     *    "cursor"?: string, //The `next_cursor` from the page before. Leave it out for the first page.
     * } $queryParameters
     * @throws \Venne\OpenAPI\Exception\ListRiskChecksUnauthorizedException
     * @throws \Venne\OpenAPI\Exception\ListRiskChecksForbiddenException
     * @throws \Venne\OpenAPI\Exception\ListRiskChecksConflictException
     * @throws \Venne\OpenAPI\Exception\ListRiskChecksUnprocessableEntityException
     * @throws \Venne\OpenAPI\Exception\ListRiskChecksTooManyRequestsException
     * @throws \Venne\OpenAPI\Exception\ListRiskChecksServiceUnavailableException
     * @throws \Venne\OpenAPI\Exception\BadResponseException
     *
     * @return \Venne\OpenAPI\Model\ListRiskChecksResponse
     */
    public function listRiskChecks(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Venne\OpenAPI\Endpoint\ListRiskChecks($queryParameters));
    }
    /**
     * Create a risk check
     *
     * Checks a person for signs of identity fraud.
     * Venne searches its fraud intelligence network for signs that the identity is stolen, synthetic or shared with other people. It also checks how long the person's email address and phone number have been in use.
     * Add `enrichments` to check more. The more you add, the more complete the details you send need to be.
     * | `enrichments` | Checks | Needs |
     * |---|---|---|
     * | `OFFICIAL_RECORDS` | Official and semi-official records from around the world, for evidence of the person's identity and address. You can use it for FCA-compliant eKYC. | An `address` |
     * | `AML` | Over [280 global databases](https://venne.tech/coverage/) of people and entities connected to financial or economic crime, including sanctions, watchlists and politically exposed people. | |
     * | `ADVERSE_MEDIA` | News coverage of wrongdoing linked to fraud or financial crime. | |
     * Returns the risk check. It always has a `risk_score` between 0 and 100 and a `recommendation` based on it, along with the trust and fraud signals behind them. A closed account can't be checked. [Reopen it](/api/v2/reopen-account) first.
     * ### A new person
     * For someone new, send their details. The risk check creates an account and returns its ID as `account_id`. Save it and send it from then on. A risk check without `account_id` always creates a new account. The account is monitored unless you send `monitoring: { enabled: false }`.
     * ### A person you've checked before
     * For someone you've checked before, send their `account_id`. The risk check uses the account's saved details, which must include a name and date of birth. To add them, use [Update an account](/api/v2/update-account). `phone`, `address` or `face_scan_id` sent with it are used for this risk check only. To change the account, use [Update an account](/api/v2/update-account).
     * ### Face scan
     * Venne compares the face with every face on the Venne network, to catch one person applying under several identities. [Upload an artefact](/api/v2/upload-artefact) as a `FACE_SCAN`, then send its ID as `face_scan_id`.
     * ### Sandbox
     * The first name picks what the checks find. The `risk_score` and `recommendation` follow from it as they would live. For a risk check by `account_id`, the account's first name is used.
     * | `first_name` | What the checks find |
     * |---|---|
     * | Ends in `+review`, such as `Emily+review` | Possible matches |
     * | Ends in `+reject` | Strong matches |
     * | Any other | Nothing |
     * @param \Venne\OpenAPI\Model\CheckRiskRequest $requestBody
     * @throws \Venne\OpenAPI\Exception\CreateRiskCheckUnauthorizedException
     * @throws \Venne\OpenAPI\Exception\CreateRiskCheckForbiddenException
     * @throws \Venne\OpenAPI\Exception\CreateRiskCheckMethodNotAllowedException
     * @throws \Venne\OpenAPI\Exception\CreateRiskCheckConflictException
     * @throws \Venne\OpenAPI\Exception\CreateRiskCheckRequestEntityTooLargeException
     * @throws \Venne\OpenAPI\Exception\CreateRiskCheckUnprocessableEntityException
     * @throws \Venne\OpenAPI\Exception\CreateRiskCheckTooManyRequestsException
     * @throws \Venne\OpenAPI\Exception\CreateRiskCheckServiceUnavailableException
     * @throws \Venne\OpenAPI\Exception\BadResponseException
     *
     * @return \Venne\OpenAPI\Model\RiskCheckResponse
     */
    public function createRiskCheck(\Venne\OpenAPI\Model\CheckRiskRequest $requestBody)
    {
        return $this->executeEndpoint(new \Venne\OpenAPI\Endpoint\CreateRiskCheck($requestBody));
    }
    /**
     * Retrieve a risk check
     *
     * Retrieves a risk check.
     * Returns the risk check. An erased risk check returns its `id` with `deleted` set to `true`.
     * @param string $id The ID of the risk check, prefixed with `rc_`.
     * @throws \Venne\OpenAPI\Exception\GetRiskCheckUnauthorizedException
     * @throws \Venne\OpenAPI\Exception\GetRiskCheckForbiddenException
     * @throws \Venne\OpenAPI\Exception\GetRiskCheckNotFoundException
     * @throws \Venne\OpenAPI\Exception\GetRiskCheckTooManyRequestsException
     * @throws \Venne\OpenAPI\Exception\GetRiskCheckServiceUnavailableException
     * @throws \Venne\OpenAPI\Exception\BadResponseException
     *
     * @return \Venne\OpenAPI\Model\RiskCheckResponse
     */
    public function getRiskCheck(string $id)
    {
        return $this->executeEndpoint(new \Venne\OpenAPI\Endpoint\GetRiskCheck($id));
    }
    /**
     * Share a risk check
     *
     * Creates a link to a risk check's results page, which anyone with the link can open without signing in.
     * The link works until `expires_at`, or until the risk check is erased.
     * Returns the share link.
     * @param string $id The ID of the risk check, prefixed with `rc_`.
     * @param null|\Venne\OpenAPI\Model\ShareRiskCheckRequest $requestBody
     * @throws \Venne\OpenAPI\Exception\ShareRiskCheckUnauthorizedException
     * @throws \Venne\OpenAPI\Exception\ShareRiskCheckForbiddenException
     * @throws \Venne\OpenAPI\Exception\ShareRiskCheckNotFoundException
     * @throws \Venne\OpenAPI\Exception\ShareRiskCheckMethodNotAllowedException
     * @throws \Venne\OpenAPI\Exception\ShareRiskCheckRequestEntityTooLargeException
     * @throws \Venne\OpenAPI\Exception\ShareRiskCheckUnprocessableEntityException
     * @throws \Venne\OpenAPI\Exception\ShareRiskCheckTooManyRequestsException
     * @throws \Venne\OpenAPI\Exception\ShareRiskCheckServiceUnavailableException
     * @throws \Venne\OpenAPI\Exception\BadResponseException
     *
     * @return \Venne\OpenAPI\Model\ShareRiskCheckResponse
     */
    public function shareRiskCheck(string $id, ?\Venne\OpenAPI\Model\ShareRiskCheckRequest $requestBody = null)
    {
        return $this->executeEndpoint(new \Venne\OpenAPI\Endpoint\ShareRiskCheck($id, $requestBody));
    }
    /**
     * Retrieve a postcode
     *
     * Retrieves a UK postcode and every address at it.
     * Send any of them straight to `address` in [Create an account](/api/v2/create-account) or [Create a risk check](/api/v2/create-risk-check).
     * Returns the postcode.
     * ### Sandbox
     * Only `SW1A 2AA`, `NW1 6XE` and `AB11 6BH` have addresses. No other postcode is found.
     * @param string $postcode The UK postcode. Spaces and letter case don't matter.
     * @throws \Venne\OpenAPI\Exception\GetPostcodeUnauthorizedException
     * @throws \Venne\OpenAPI\Exception\GetPostcodeForbiddenException
     * @throws \Venne\OpenAPI\Exception\GetPostcodeNotFoundException
     * @throws \Venne\OpenAPI\Exception\GetPostcodeTooManyRequestsException
     * @throws \Venne\OpenAPI\Exception\GetPostcodeServiceUnavailableException
     * @throws \Venne\OpenAPI\Exception\BadResponseException
     *
     * @return \Venne\OpenAPI\Model\PostcodeResponse
     */
    public function getPostcode(string $postcode)
    {
        return $this->executeEndpoint(new \Venne\OpenAPI\Endpoint\GetPostcode($postcode));
    }
    /**
     * Create an access token
     *
     * Creates an access token from your client ID and secret key, to send on every other request.
     * Find your client ID and secret keys under API integration in the dashboard. Send the token in the `Authorization` header, as `Bearer <access_token>`. A token lasts 24 hours. Request a new one before `expires_at`. Keep your secret key on your server. Never send it from a browser or a mobile app.
     * Returns the access token.
     * ### Sandbox
     * A sandbox secret key creates a sandbox token, and every request made with it is in sandbox. A live secret key creates a live token.
     * @param \Venne\OpenAPI\Model\AuthenticateRequest $requestBody
     * @throws \Venne\OpenAPI\Exception\AuthenticateUnauthorizedException
     * @throws \Venne\OpenAPI\Exception\AuthenticateMethodNotAllowedException
     * @throws \Venne\OpenAPI\Exception\AuthenticateRequestEntityTooLargeException
     * @throws \Venne\OpenAPI\Exception\AuthenticateUnprocessableEntityException
     * @throws \Venne\OpenAPI\Exception\AuthenticateTooManyRequestsException
     * @throws \Venne\OpenAPI\Exception\AuthenticateServiceUnavailableException
     * @throws \Venne\OpenAPI\Exception\BadResponseException
     *
     * @return \Venne\OpenAPI\Model\AuthenticateResponse
     */
    public function authenticate(\Venne\OpenAPI\Model\AuthenticateRequest $requestBody)
    {
        return $this->executeEndpoint(new \Venne\OpenAPI\Endpoint\Authenticate($requestBody));
    }
    /**
     * Upload an artefact
     *
     * Uploads a file, so you can send its ID in other requests.
     * Send the `file` and its `purpose` as `multipart/form-data`. The file is checked as it's uploaded. A file that can't be used fails here, not in a later request.
     * Returns the artefact.
     * ### Expiry
     * An artefact is deleted 24 hours after it's created, unless an account keeps it.
     * @param \Venne\OpenAPI\Model\ArtefactsPostBody $requestBody
     * @throws \Venne\OpenAPI\Exception\UploadArtefactUnauthorizedException
     * @throws \Venne\OpenAPI\Exception\UploadArtefactForbiddenException
     * @throws \Venne\OpenAPI\Exception\UploadArtefactMethodNotAllowedException
     * @throws \Venne\OpenAPI\Exception\UploadArtefactUnprocessableEntityException
     * @throws \Venne\OpenAPI\Exception\UploadArtefactTooManyRequestsException
     * @throws \Venne\OpenAPI\Exception\UploadArtefactServiceUnavailableException
     * @throws \Venne\OpenAPI\Exception\BadResponseException
     *
     * @return \Venne\OpenAPI\Model\ArtefactResponse
     */
    public function uploadArtefact(\Venne\OpenAPI\Model\ArtefactsPostBody $requestBody)
    {
        return $this->executeEndpoint(new \Venne\OpenAPI\Endpoint\UploadArtefact($requestBody));
    }
    /**
     * Retrieve an artefact
     *
     * Retrieves an artefact.
     * A file a verification returned has a `download_url`, which works for 30 minutes. Retrieve the artefact again for a new one. A file you uploaded can't be downloaded.
     * Returns the artefact.
     * ### Expiry
     * An artefact is deleted 24 hours after it's created, unless an account keeps it. `expires_at` says when, and is `null` while an account keeps it.
     * @param string $id The ID of the artefact, prefixed with `art_`.
     * @throws \Venne\OpenAPI\Exception\GetArtefactUnauthorizedException
     * @throws \Venne\OpenAPI\Exception\GetArtefactForbiddenException
     * @throws \Venne\OpenAPI\Exception\GetArtefactNotFoundException
     * @throws \Venne\OpenAPI\Exception\GetArtefactTooManyRequestsException
     * @throws \Venne\OpenAPI\Exception\GetArtefactServiceUnavailableException
     * @throws \Venne\OpenAPI\Exception\BadResponseException
     *
     * @return \Venne\OpenAPI\Model\ArtefactResponse
     */
    public function getArtefact(string $id)
    {
        return $this->executeEndpoint(new \Venne\OpenAPI\Endpoint\GetArtefact($id));
    }
    /**
     * List alerts
     *
     * Lists your alerts, newest first.
     * Only monitored accounts get `AML` alerts. Every account can get `FRAUD` alerts.
     * Each alert keeps the match as it was when the alert was raised. Only `status` and `reviewed_at` change, when you review it.
     * Leaves out reviewed alerts unless you set `status`. To check whether an account has an alert to review, send `account_id` and `limit=1`.
     * Returns a dictionary with a `data` property that contains up to `limit` alerts. To get the next page, send `next_cursor` as `cursor`. See [Pagination](/pagination).
     * ### Sandbox
     * Alerts aren't raised on their own in sandbox. [Trigger one from the dashboard](/sandbox#alerts).
     * @param array{
     *    "account_id"?: string, //The ID of an account, prefixed with `acc_`. Only its alerts are returned.
     *    "source"?: string, //Only return alerts from this `source`.
     *    "status"?: string, //Which alerts to return. Defaults to `NEW`.
     *    "limit"?: int|float, //A limit on the number of alerts to return, between 1 and 100. Defaults to 10.
     *    "cursor"?: string, //The `next_cursor` from the page before. Leave it out for the first page.
     * } $queryParameters
     * @throws \Venne\OpenAPI\Exception\ListAlertsUnauthorizedException
     * @throws \Venne\OpenAPI\Exception\ListAlertsForbiddenException
     * @throws \Venne\OpenAPI\Exception\ListAlertsConflictException
     * @throws \Venne\OpenAPI\Exception\ListAlertsUnprocessableEntityException
     * @throws \Venne\OpenAPI\Exception\ListAlertsTooManyRequestsException
     * @throws \Venne\OpenAPI\Exception\ListAlertsServiceUnavailableException
     * @throws \Venne\OpenAPI\Exception\BadResponseException
     *
     * @return \Venne\OpenAPI\Model\ListAlertsResponse
     */
    public function listAlerts(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Venne\OpenAPI\Endpoint\ListAlerts($queryParameters));
    }
    /**
     * Retrieve an alert
     *
     * Retrieves an alert.
     * Returns the alert. An alert is deleted when its account is erased. A `FRAUD` alert is also deleted when the person it matched is unblocked.
     * @param string $id The ID of the alert, prefixed with `alr_`.
     * @throws \Venne\OpenAPI\Exception\GetAlertUnauthorizedException
     * @throws \Venne\OpenAPI\Exception\GetAlertForbiddenException
     * @throws \Venne\OpenAPI\Exception\GetAlertNotFoundException
     * @throws \Venne\OpenAPI\Exception\GetAlertTooManyRequestsException
     * @throws \Venne\OpenAPI\Exception\GetAlertServiceUnavailableException
     * @throws \Venne\OpenAPI\Exception\BadResponseException
     *
     * @return \Venne\OpenAPI\Model\AmlAlertResponse|\Venne\OpenAPI\Model\FraudAlertResponse
     */
    public function getAlert(string $id)
    {
        return $this->executeEndpoint(new \Venne\OpenAPI\Endpoint\GetAlert($id));
    }
    /**
     * Review an alert
     *
     * Marks an alert as reviewed.
     * A review can't be undone, and doesn't change monitoring on the account. Reviewing it again returns it unchanged.
     * Returns the reviewed alert.
     * @param string $id The ID of the alert, prefixed with `alr_`.
     * @throws \Venne\OpenAPI\Exception\ReviewAlertUnauthorizedException
     * @throws \Venne\OpenAPI\Exception\ReviewAlertForbiddenException
     * @throws \Venne\OpenAPI\Exception\ReviewAlertNotFoundException
     * @throws \Venne\OpenAPI\Exception\ReviewAlertMethodNotAllowedException
     * @throws \Venne\OpenAPI\Exception\ReviewAlertUnprocessableEntityException
     * @throws \Venne\OpenAPI\Exception\ReviewAlertTooManyRequestsException
     * @throws \Venne\OpenAPI\Exception\ReviewAlertServiceUnavailableException
     * @throws \Venne\OpenAPI\Exception\BadResponseException
     *
     * @return \Venne\OpenAPI\Model\AmlAlertResponse|\Venne\OpenAPI\Model\FraudAlertResponse
     */
    public function reviewAlert(string $id)
    {
        return $this->executeEndpoint(new \Venne\OpenAPI\Endpoint\ReviewAlert($id));
    }
    /**
     * List accounts
     *
     * Lists your accounts, newest first. Leaves out closed accounts unless you set `status`. Erased accounts are never listed.
     * Returns a dictionary with a `data` property that contains up to `limit` accounts. To get the next page, send `next_cursor` as `cursor`. See [Pagination](/pagination).
     * @param array{
     *    "status"?: string, //Which accounts to return. Defaults to `OPEN`.
     *    "reference_id"?: string, //Only return accounts with this `reference_id`.
     *    "limit"?: int|float, //A limit on the number of accounts to return, between 1 and 100. Defaults to 10.
     *    "cursor"?: string, //The `next_cursor` from the page before. Leave it out for the first page.
     * } $queryParameters
     * @throws \Venne\OpenAPI\Exception\ListAccountsUnauthorizedException
     * @throws \Venne\OpenAPI\Exception\ListAccountsForbiddenException
     * @throws \Venne\OpenAPI\Exception\ListAccountsUnprocessableEntityException
     * @throws \Venne\OpenAPI\Exception\ListAccountsTooManyRequestsException
     * @throws \Venne\OpenAPI\Exception\ListAccountsServiceUnavailableException
     * @throws \Venne\OpenAPI\Exception\BadResponseException
     *
     * @return \Venne\OpenAPI\Model\ListAccountsResponse
     */
    public function listAccounts(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Venne\OpenAPI\Endpoint\ListAccounts($queryParameters));
    }
    /**
     * Create an account
     *
     * Creates an account for a person you check.
     * An account needs an email, or a first name, last name and date of birth.
     * A risk check sent with its `id` as `account_id` uses the account's details. See [Create a risk check](/api/v2/create-risk-check).
     * Returns the account.
     * ### Monitoring
     * A new account is monitored unless you send `monitoring: { enabled: false }`. Monitoring needs a name and date of birth. Until the account has both, `monitoring.pending_details` lists what's missing, and monitoring starts once you add them with [Update an account](/api/v2/update-account).
     * @param \Venne\OpenAPI\Model\CreateAccountRequest $requestBody
     * @throws \Venne\OpenAPI\Exception\CreateAccountUnauthorizedException
     * @throws \Venne\OpenAPI\Exception\CreateAccountForbiddenException
     * @throws \Venne\OpenAPI\Exception\CreateAccountMethodNotAllowedException
     * @throws \Venne\OpenAPI\Exception\CreateAccountRequestEntityTooLargeException
     * @throws \Venne\OpenAPI\Exception\CreateAccountUnprocessableEntityException
     * @throws \Venne\OpenAPI\Exception\CreateAccountTooManyRequestsException
     * @throws \Venne\OpenAPI\Exception\CreateAccountServiceUnavailableException
     * @throws \Venne\OpenAPI\Exception\BadResponseException
     *
     * @return \Venne\OpenAPI\Model\AccountResponse
     */
    public function createAccount(\Venne\OpenAPI\Model\CreateAccountRequest $requestBody)
    {
        return $this->executeEndpoint(new \Venne\OpenAPI\Endpoint\CreateAccount($requestBody));
    }
    /**
     * Erase an account
     *
     * Erases an account's personal data, and its verification sessions, risk checks and alerts. It can't be undone.
     * Returns the account's `id` with `deleted` set to `true`, even if it was already erased.
     * @param string $id The ID of the account, prefixed with `acc_`.
     * @throws \Venne\OpenAPI\Exception\EraseAccountUnauthorizedException
     * @throws \Venne\OpenAPI\Exception\EraseAccountForbiddenException
     * @throws \Venne\OpenAPI\Exception\EraseAccountNotFoundException
     * @throws \Venne\OpenAPI\Exception\EraseAccountConflictException
     * @throws \Venne\OpenAPI\Exception\EraseAccountUnprocessableEntityException
     * @throws \Venne\OpenAPI\Exception\EraseAccountTooManyRequestsException
     * @throws \Venne\OpenAPI\Exception\EraseAccountServiceUnavailableException
     * @throws \Venne\OpenAPI\Exception\BadResponseException
     *
     * @return \Venne\OpenAPI\Model\DeletedResponse
     */
    public function eraseAccount(string $id)
    {
        return $this->executeEndpoint(new \Venne\OpenAPI\Endpoint\EraseAccount($id));
    }
    /**
     * Retrieve an account
     *
     * Retrieves an account.
     * Returns the account. An erased account returns its `id` with `deleted` set to `true`. An account merged into another also returns `merged_into`. Use that ID from then on.
     * @param string $id The ID of the account, prefixed with `acc_`.
     * @throws \Venne\OpenAPI\Exception\GetAccountUnauthorizedException
     * @throws \Venne\OpenAPI\Exception\GetAccountForbiddenException
     * @throws \Venne\OpenAPI\Exception\GetAccountNotFoundException
     * @throws \Venne\OpenAPI\Exception\GetAccountTooManyRequestsException
     * @throws \Venne\OpenAPI\Exception\GetAccountServiceUnavailableException
     * @throws \Venne\OpenAPI\Exception\BadResponseException
     *
     * @return \Venne\OpenAPI\Model\AccountResponse
     */
    public function getAccount(string $id)
    {
        return $this->executeEndpoint(new \Venne\OpenAPI\Endpoint\GetAccount($id));
    }
    /**
     * Update an account
     *
     * Updates an account with the fields you send, leaving the rest unchanged.
     * Setting `email`, `phone`, `address` or `face_scan_id` to `null` removes it. If the account is blocked, a new email address or face is blocked too. Erasing the account deletes them.
     * Returns the updated account. A closed account can't be updated. [Reopen it](/api/v2/reopen-account) first.
     * @param string $id The ID of the account, prefixed with `acc_`.
     * @param \Venne\OpenAPI\Model\UpdateAccountRequest $requestBody
     * @throws \Venne\OpenAPI\Exception\UpdateAccountUnauthorizedException
     * @throws \Venne\OpenAPI\Exception\UpdateAccountForbiddenException
     * @throws \Venne\OpenAPI\Exception\UpdateAccountNotFoundException
     * @throws \Venne\OpenAPI\Exception\UpdateAccountMethodNotAllowedException
     * @throws \Venne\OpenAPI\Exception\UpdateAccountConflictException
     * @throws \Venne\OpenAPI\Exception\UpdateAccountRequestEntityTooLargeException
     * @throws \Venne\OpenAPI\Exception\UpdateAccountUnprocessableEntityException
     * @throws \Venne\OpenAPI\Exception\UpdateAccountTooManyRequestsException
     * @throws \Venne\OpenAPI\Exception\UpdateAccountServiceUnavailableException
     * @throws \Venne\OpenAPI\Exception\BadResponseException
     *
     * @return \Venne\OpenAPI\Model\AccountResponse
     */
    public function updateAccount(string $id, \Venne\OpenAPI\Model\UpdateAccountRequest $requestBody)
    {
        return $this->executeEndpoint(new \Venne\OpenAPI\Endpoint\UpdateAccount($id, $requestBody));
    }
    /**
     * Close an account
     *
     * Closes an account, so it's left out of [List accounts](/api/v2/list-accounts).
     * You can still retrieve a closed account and its risk checks. It can't be updated or used in a risk check until you [reopen it](/api/v2/reopen-account). Closing it again returns it unchanged.
     * Returns the closed account.
     * ### Monitoring
     * A closed account isn't monitored, so its `monitoring.enabled` is `false`. Its alerts are kept.
     * @param string $id The ID of the account, prefixed with `acc_`.
     * @throws \Venne\OpenAPI\Exception\CloseAccountUnauthorizedException
     * @throws \Venne\OpenAPI\Exception\CloseAccountForbiddenException
     * @throws \Venne\OpenAPI\Exception\CloseAccountNotFoundException
     * @throws \Venne\OpenAPI\Exception\CloseAccountMethodNotAllowedException
     * @throws \Venne\OpenAPI\Exception\CloseAccountConflictException
     * @throws \Venne\OpenAPI\Exception\CloseAccountUnprocessableEntityException
     * @throws \Venne\OpenAPI\Exception\CloseAccountTooManyRequestsException
     * @throws \Venne\OpenAPI\Exception\CloseAccountServiceUnavailableException
     * @throws \Venne\OpenAPI\Exception\BadResponseException
     *
     * @return \Venne\OpenAPI\Model\AccountResponse
     */
    public function closeAccount(string $id)
    {
        return $this->executeEndpoint(new \Venne\OpenAPI\Endpoint\CloseAccount($id));
    }
    /**
     * Reopen an account
     *
     * Reopens a closed account, so it's listed again and can be updated and used in risk checks.
     * Reopening an account that isn't closed returns it unchanged.
     * Returns the reopened account.
     * ### Monitoring
     * Monitoring resumes, with its original `monitoring.enabled_at`, if the account was monitored before it was closed and your plan includes Alerts.
     * @param string $id The ID of the account, prefixed with `acc_`.
     * @throws \Venne\OpenAPI\Exception\ReopenAccountUnauthorizedException
     * @throws \Venne\OpenAPI\Exception\ReopenAccountForbiddenException
     * @throws \Venne\OpenAPI\Exception\ReopenAccountNotFoundException
     * @throws \Venne\OpenAPI\Exception\ReopenAccountMethodNotAllowedException
     * @throws \Venne\OpenAPI\Exception\ReopenAccountConflictException
     * @throws \Venne\OpenAPI\Exception\ReopenAccountUnprocessableEntityException
     * @throws \Venne\OpenAPI\Exception\ReopenAccountTooManyRequestsException
     * @throws \Venne\OpenAPI\Exception\ReopenAccountServiceUnavailableException
     * @throws \Venne\OpenAPI\Exception\BadResponseException
     *
     * @return \Venne\OpenAPI\Model\AccountResponse
     */
    public function reopenAccount(string $id)
    {
        return $this->executeEndpoint(new \Venne\OpenAPI\Endpoint\ReopenAccount($id));
    }
    /**
     * Block an account
     *
     * Blocks the account for your team. Venne reviews every block.
     * While it's blocked, the account's open verification sessions become `BLOCKED`, and new ones can't be created. Risk checks that use any of its email addresses or faces are flagged, including ones it gets later. Sessions and checks that already have a result don't change. See [Blocked sessions](/verification-sessions#blocked-sessions).
     * Returns the account, with `blocked_at` and `block_details` set. Blocking an account that's already blocked returns it unchanged.
     * ### Lifting a block
     * Only Venne can lift a block. To ask, [contact us](mailto:hello@venne.tech). Closing or erasing the account doesn't lift it.
     * ### Sandbox
     * In sandbox, a block applies to your sandbox only, and Venne doesn't review it. To clear sandbox blocks, reset your sandbox from the dashboard.
     * @param string $id The ID of the account, prefixed with `acc_`.
     * @param \Venne\OpenAPI\Model\BlockAccountRequest $requestBody
     * @throws \Venne\OpenAPI\Exception\BlockAccountUnauthorizedException
     * @throws \Venne\OpenAPI\Exception\BlockAccountForbiddenException
     * @throws \Venne\OpenAPI\Exception\BlockAccountNotFoundException
     * @throws \Venne\OpenAPI\Exception\BlockAccountMethodNotAllowedException
     * @throws \Venne\OpenAPI\Exception\BlockAccountConflictException
     * @throws \Venne\OpenAPI\Exception\BlockAccountRequestEntityTooLargeException
     * @throws \Venne\OpenAPI\Exception\BlockAccountUnprocessableEntityException
     * @throws \Venne\OpenAPI\Exception\BlockAccountTooManyRequestsException
     * @throws \Venne\OpenAPI\Exception\BlockAccountServiceUnavailableException
     * @throws \Venne\OpenAPI\Exception\BadResponseException
     *
     * @return \Venne\OpenAPI\Model\AccountResponse
     */
    public function blockAccount(string $id, \Venne\OpenAPI\Model\BlockAccountRequest $requestBody)
    {
        return $this->executeEndpoint(new \Venne\OpenAPI\Endpoint\BlockAccount($id, $requestBody));
    }
    /**
     * Monitor an account
     *
     * Turns monitoring on or off for an account.
     * Returns the updated account. Sending the same value again returns it unchanged. Monitoring can't be changed on a closed account. [Reopen it](/api/v2/reopen-account) first. Turning it on needs the account's name and date of birth. To add them, use [Update an account](/api/v2/update-account).
     * ### Monitoring
     * While an account is monitored, Venne screens the person regularly and raises an alert for each new match. See [List alerts](/api/v2/list-alerts). Turning it off keeps the alerts already raised.
     * ### Sandbox
     * Alerts aren't raised on their own in sandbox. [Trigger one from the dashboard](/sandbox#alerts).
     * @param string $id The ID of the account, prefixed with `acc_`.
     * @param \Venne\OpenAPI\Model\MonitorAccountRequest $requestBody
     * @throws \Venne\OpenAPI\Exception\MonitorAccountUnauthorizedException
     * @throws \Venne\OpenAPI\Exception\MonitorAccountForbiddenException
     * @throws \Venne\OpenAPI\Exception\MonitorAccountNotFoundException
     * @throws \Venne\OpenAPI\Exception\MonitorAccountMethodNotAllowedException
     * @throws \Venne\OpenAPI\Exception\MonitorAccountConflictException
     * @throws \Venne\OpenAPI\Exception\MonitorAccountRequestEntityTooLargeException
     * @throws \Venne\OpenAPI\Exception\MonitorAccountUnprocessableEntityException
     * @throws \Venne\OpenAPI\Exception\MonitorAccountTooManyRequestsException
     * @throws \Venne\OpenAPI\Exception\MonitorAccountServiceUnavailableException
     * @throws \Venne\OpenAPI\Exception\BadResponseException
     *
     * @return \Venne\OpenAPI\Model\AccountResponse
     */
    public function monitorAccount(string $id, \Venne\OpenAPI\Model\MonitorAccountRequest $requestBody)
    {
        return $this->executeEndpoint(new \Venne\OpenAPI\Endpoint\MonitorAccount($id, $requestBody));
    }
    /**
     * @param list<callable(\Symfony\Contracts\HttpClient\HttpClientInterface): \Symfony\Contracts\HttpClient\HttpClientInterface> $additionalPlugins HttpClientInterface decorator factories, applied left-to-right after the server URL decorator
     * @param list<\Symfony\Component\Serializer\Normalizer\NormalizerInterface|\Symfony\Component\Serializer\Normalizer\DenormalizerInterface> $additionalNormalizers
     */
    public static function create(?\Symfony\Contracts\HttpClient\HttpClientInterface $httpClient = null, array $additionalPlugins = [], array $additionalNormalizers = [], bool $applyServerPlugins = true)
    {
        $plugins = [];
        if (null === $httpClient) {
            $httpClient = \Symfony\Component\HttpClient\HttpClient::create();
        }
        if ($applyServerPlugins) {
            $plugins[] = new \Jane\Component\OpenApiRuntime\Client\Plugin\ServerUrlHttpClient('https://api.venne.app/v2');
        }
        if (count($additionalPlugins) > 0) {
            $plugins = array_merge($plugins, $additionalPlugins);
        }
        foreach ($plugins as $plugin) {
            $httpClient = $plugin($httpClient);
        }
        $normalizers = [new \Symfony\Component\Serializer\Normalizer\ArrayDenormalizer(), new \Venne\OpenAPI\Normalizer\JaneObjectNormalizer(), new \Symfony\Component\Serializer\Normalizer\BackedEnumNormalizer(), new \Jane\Component\JsonSchemaRuntime\Normalizer\StdClassNormalizer()];
        if (count($additionalNormalizers) > 0) {
            $normalizers = array_merge($normalizers, $additionalNormalizers);
        }
        $serializer = new \Symfony\Component\Serializer\Serializer($normalizers, [new \Symfony\Component\Serializer\Encoder\JsonEncoder(new \Symfony\Component\Serializer\Encoder\JsonEncode(), new \Symfony\Component\Serializer\Encoder\JsonDecode(['json_decode_associative' => true])), new \Venne\OpenAPI\Runtime\Client\FormEncoder()]);
        return new static($httpClient, $serializer);
    }
}