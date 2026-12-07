<?php
/**
 * Reads information about the DaData account.
 * @package       WT Dadata library package
 * @subpackage    Webtolk/Dadata
 * @author        WebTolk
 * @copyright     Copyright (c) 2026 WebTolk.
 * @version       __DEPLOY_VERSION__
 * @license       GNU General Public License version 3 or later.
 * @link          https://web-tolk.ru
 */

declare(strict_types=1);

namespace Webtolk\Dadata\Api;

use stdClass;
use Webtolk\Dadata\DadataException;
use Webtolk\Dadata\Dto\Balance;
use Webtolk\Dadata\Request;

\defined('_JEXEC') or die;

final class Profile
{
    /**
     * The base URL for DaData account and reference data operations.
     *
     * @var    string
     * @since  1.0.0
     */
    private const BASE_URL = 'https://dadata.ru/api/v2';

    /**
     * Create a client for the DaData Profile API.
     *
     * @param   Request  $request  The shared request client.
     *
     * @since   1.0.0
     */
    public function __construct(private readonly Request $request)
    {
    }

    /**
     * Read the DaData account balance.
     *
     * This operation requires the secret key.
     *
     * @return  Balance  The account balance in Russian roubles.
     *
     * @since   1.0.0
     *
     * @throws  DadataException  If the request fails or DaData returns an unexpected response.
     */
    public function getBalance(): Balance
    {
        $operation = 'get_balance';
        $response = $this->getObject($operation, '/profile/balance', requiresSecret: true);
        $balance = $response->balance ?? null;

        if (!is_int($balance) && !is_float($balance)) {
            throw new DadataException($operation, DadataException::RESPONSE, 'Expected a numeric balance.');
        }

        return new Balance($balance);
    }

    /**
     * Read the account's daily service usage statistics.
     *
     * This operation requires the secret key.
     *
     * @return  stdClass  The usage and remaining request counts supplied by DaData.
     *
     * @since   1.0.0
     *
     * @throws  DadataException  If the request fails or DaData returns an unexpected response.
     */
    public function getDailyStats(): stdClass
    {
        return $this->getObject('get_daily_stats', '/stat/daily', requiresSecret: true);
    }

    /**
     * Read the versions of the reference data published by DaData.
     *
     * @return  stdClass  The version information grouped by DaData service.
     *
     * @since   1.0.0
     *
     * @throws  DadataException  If the request fails or DaData returns an unexpected response.
     */
    public function getVersions(): stdClass
    {
        return $this->getObject('get_versions', '/version');
    }

    /**
     * Fetch a Profile endpoint and validate its JSON object response.
     *
     * @param   string   $operation       The DaData operation identifier used in errors.
     * @param   string   $path            The endpoint path relative to the Profile API base URL.
     * @param   boolean  $requiresSecret  Whether to send the secret key with the request.
     *
     * @return  stdClass  The decoded response object.
     *
     * @since   1.0.0
     *
     * @throws  DadataException  If the request fails or DaData returns an unexpected response.
     */
    private function getObject(string $operation, string $path, bool $requiresSecret = false): stdClass
    {
        $response = $this->request->send($operation, self::BASE_URL . $path, requiresSecret: $requiresSecret);

        if (!$response instanceof stdClass) {
            throw new DadataException($operation, DadataException::RESPONSE, 'Expected a JSON object.');
        }

        return $response;
    }
}
