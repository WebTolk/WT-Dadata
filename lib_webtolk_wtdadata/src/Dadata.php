<?php
/**
 * Facade for the WT Dadata API clients.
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

use Joomla\CMS\Plugin\PluginHelper;
use Joomla\Http\Http;
use Joomla\Registry\Registry;
use Webtolk\Dadata\Api\Cleaner;
use Webtolk\Dadata\Api\Profile;
use Webtolk\Dadata\Api\Suggestions;

\defined('_JEXEC') or die;

final class Dadata
{
    /**
     * The default request timeout in seconds.
     *
     * @var    integer
     * @since  1.0.0
     */
    private const DEFAULT_TIMEOUT = 10;

    private readonly Suggestions $suggestions;
    private readonly Cleaner $cleaner;
    private readonly Profile $profile;

    /**
     * Create the DaData API clients with a shared Joomla HTTP client.
     *
     * Omit the API token to use the credentials saved in the enabled System - WT Dadata plugin.
     * An empty or whitespace-only secret key is treated as absent.
     * Cleaner, protected Suggestions and selected Profile operations require a secret key.
     *
     * @param   string|null   $apiKey     The DaData API token, or null to read the plugin settings.
     * @param   string|null   $secretKey  The secret key for operations that require it.
     * @param   Http|null     $http       A Joomla HTTP client, or null to create the default client.
     * @param   integer|null  $timeout    The request timeout in seconds, or null to use the configured default.
     *
     * @since   1.0.0
     *
     * @throws  DadataException            If the plugin is unavailable or has no API key.
     * @throws  \InvalidArgumentException  If the credentials or timeout are invalid.
     * @throws  \RuntimeException          If Joomla cannot read the settings or create an HTTP transport.
     */
    public function __construct(
        ?string $apiKey = null,
        ?string $secretKey = null,
        ?Http $http = null,
        ?int $timeout = null,
    ) {
        if ($apiKey === null) {
            $plugin = PluginHelper::getPlugin('system', 'wtdadata');
            $params = new Registry($plugin->params ?? null);
            $apiKey = $params->get('api_key');

            if (!is_string($apiKey) || trim($apiKey) === '') {
                throw new DadataException(
                    __FUNCTION__,
                    DadataException::CONFIGURATION,
                    'Enable the System - WT Dadata plugin and set its API key.',
                );
            }

            $secretKey ??= $params->get('secret_key');
            $timeout ??= (int) $params->get('timeout', self::DEFAULT_TIMEOUT);
        }

        $secretKey = is_string($secretKey) && trim($secretKey) !== '' ? $secretKey : null;
        $request = new Request($apiKey, $secretKey, $http, $timeout ?? self::DEFAULT_TIMEOUT);

        $this->suggestions = new Suggestions($request);
        $this->cleaner = new Cleaner($request);
        $this->profile = new Profile($request);
    }

    /**
     * Get the client for suggestions, lookups and geolocation.
     *
     * @return  Suggestions  The Suggestions API client.
     *
     * @since   1.0.0
     */
    public function suggestions(): Suggestions
    {
        return $this->suggestions;
    }

    /**
     * Get the client for standardising values and records.
     *
     * @return  Cleaner  The Cleaner API client.
     *
     * @since   1.0.0
     */
    public function cleaner(): Cleaner
    {
        return $this->cleaner;
    }

    /**
     * Get the client for account information and reference data versions.
     *
     * @return  Profile  The Profile API client.
     *
     * @since   1.0.0
     */
    public function profile(): Profile
    {
        return $this->profile;
    }
}
