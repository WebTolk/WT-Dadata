<?php
/**
 * Reports failures from DaData operations.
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

use RuntimeException;

\defined('_JEXEC') or die;

final class DadataException extends RuntimeException
{
    /**
     * The operation cannot start with the supplied connection settings.
     *
     * @var    string
     * @since  1.0.0
     */
    public const CONFIGURATION = 'configuration';

    /**
     * The request payload could not be encoded.
     *
     * @var    string
     * @since  1.0.0
     */
    public const REQUEST = 'request';

    /**
     * The HTTP transport could not complete the exchange.
     *
     * @var    string
     * @since  1.0.0
     */
    public const TRANSPORT = 'transport';

    /**
     * DaData returned an unsuccessful HTTP status.
     *
     * @var    string
     * @since  1.0.0
     */
    public const HTTP = 'http';

    /**
     * The response could not be decoded or has an unexpected shape.
     *
     * @var    string
     * @since  1.0.0
     */
    public const RESPONSE = 'response';

    /**
     * Describe a DaData operation failure.
     *
     * @param   string        $operation   The identifier of the failed operation.
     * @param   string        $category    The failure category, given by a class constant.
     * @param   string        $message     The human-readable failure message.
     * @param   integer|null  $httpStatus  The HTTP response status, when available.
     * @param   string|null   $apiCode     The DaData error code, when available.
     *
     * @since   1.0.0
     */
    public function __construct(
        public readonly string $operation,
        public readonly string $category,
        string $message,
        public readonly ?int $httpStatus = null,
        public readonly ?string $apiCode = null,
    ) {
        parent::__construct(sprintf('DaData %s. %s', $operation, $message), $httpStatus ?? 0);
    }
}
