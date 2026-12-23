<?php
namespace Venne;

use Jane\Component\OpenApiRuntime\Client\Plugin\ServerUrlHttpClient;
use Symfony\Component\HttpClient\HttpClient;

final class OpenApiClientFactory
{
    public static function make(string $baseUri, ?string $bearerToken = null): \Venne\OpenAPI\Client
    {
        $headers = $bearerToken === null ? [] : ['Authorization' => 'Bearer ' . $bearerToken];
        $http = new ServerUrlHttpClient($baseUri, HttpClient::create(['headers' => $headers]));

        // Skips the spec's server URL, so base_url wins
        return \Venne\OpenAPI\Client::create($http, applyServerPlugins: false);
    }
}
