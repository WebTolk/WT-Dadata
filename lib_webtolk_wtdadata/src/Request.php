<?php
/**
 * Sends DaData operations through Joomla's HTTP client.
 * @package       WT Dadata library package
 * @subpackage    Webtolk/Dadata
 * @author        WebTolk
 * @copyright     Copyright (c) 2026 WebTolk.
 * @version       __DEPLOY_VERSION__
 * @license       GNU General Public License version 3 or later.
 * @link          https://web-tolk.ru
 */

declare(strict_types=1);

namespace Webtolk\Dadata;

use Exception;
use InvalidArgumentException;
use Joomla\Http\Http;
use Joomla\Http\HttpFactory;
use JsonException;
use stdClass;

\defined('_JEXEC') or die;

/** @internal */
final class Request
{
    private readonly string $apiKey;
    private readonly ?string $secretKey;
    private readonly Http $http;

    /**
     * Validate the credentials and configure the Joomla HTTP client.
     *
     * @param   string       $apiKey     The DaData API token.
     * @param   string|null  $secretKey  The secret key for operations that require it.
     * @param   Http|null    $http       A Joomla HTTP client, or null to create the default client.
     * @param   integer      $timeout    The request timeout in seconds. Must be positive.
     *
     * @since   1.0.0
     *
     * @throws  InvalidArgumentException  If the API token is empty, the keys contain control characters, or the timeout
     *                                    is below one second.
     * @throws  \RuntimeException         If Joomla cannot provide a transport for the default HTTP client.
     */
    public function __construct(
        string $apiKey,
        ?string $secretKey,
        ?Http $http,
        private readonly int $timeout,
    ) {
        $apiKey = trim($apiKey);
        $secretKey = trim($secretKey ?? '');

        if ($apiKey === '') {
            throw new InvalidArgumentException('DaData requires an API key.');
        }

        if (preg_match('/[\x00-\x1F\x7F]/', $apiKey . $secretKey) === 1) {
            throw new InvalidArgumentException('DaData keys must contain no control characters.');
        }

        if ($timeout < 1) {
            throw new InvalidArgumentException('The DaData timeout must be a positive number of seconds.');
        }

        $this->apiKey = $apiKey;
        $this->secretKey = $secretKey !== '' ? $secretKey : null;
        $this->http = $http ?? (new HttpFactory())->getHttp(['follow_location' => false]);
    }

    /**
     * Send an authenticated request and decode its JSON response.
     *
     * A payload selects POST, including an empty array or object.
     *
     * @param   string                                 $operation       The DaData operation identifier used in errors.
     * @param   string                                 $url             The full URL of the DaData endpoint.
     * @param   array<array-key, mixed>|stdClass|null  $body            The JSON payload, or null for a GET request.
     * @param   boolean                                $requiresSecret  Whether to send the secret key with the request.
     *
     * @return  list<mixed>|stdClass  The decoded JSON array or object.
     *
     * @since   1.0.0
     *
     * @throws  DadataException  If a required secret is missing, encoding fails, or the HTTP exchange or response is
     *                           invalid.
     */
    public function send(
        string $operation,
        string $url,
        array|stdClass|null $body = null,
        bool $requiresSecret = false,
    ): array|stdClass {
        $headers = [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
            'Authorization' => 'Token ' . $this->apiKey,
        ];

        if ($requiresSecret) {
            if ($this->secretKey === null) {
                throw new DadataException($operation, DadataException::CONFIGURATION, 'This operation requires a secret key.');
            }

            $headers['X-Secret'] = $this->secretKey;
        }

        try {
            $json = $body === null ? null : json_encode($body, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
        } catch (JsonException) {
            throw new DadataException($operation, DadataException::REQUEST, 'The request could not be encoded as JSON.');
        }

        try {
            $response = $json === null
                ? $this->http->get($url, $headers, $this->timeout)
                : $this->http->post($url, $json, $headers, $this->timeout);
        } catch (Exception) {
            throw new DadataException($operation, DadataException::TRANSPORT, 'The HTTP request failed.');
        }

        $status = $response->getStatusCode();
        $content = (string) $response->getBody();

        if ($status < 200 || $status >= 300) {
            $error = json_decode($content);
            $code = $error instanceof stdClass ? ($error->code ?? null) : null;
            $apiCode = is_string($code) && preg_match('/\A[A-Za-z0-9._-]{1,80}\z/', $code) === 1 ? $code : null;

            throw new DadataException($operation, DadataException::HTTP, 'HTTP ' . $status . '.', $status, $apiCode);
        }

        try {
            $data = json_decode($content, flags: JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            throw new DadataException($operation, DadataException::RESPONSE, 'The response is not valid JSON.', $status);
        }

        if (!is_array($data) && !$data instanceof stdClass) {
            throw new DadataException($operation, DadataException::RESPONSE, 'Expected a JSON object or array.', $status);
        }

        return $data;
    }
}
