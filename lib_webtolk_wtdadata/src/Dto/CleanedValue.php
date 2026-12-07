<?php
/**
 * A standardized value with fields for its Cleaner type.
 * @package       WT Dadata library package
 * @subpackage    Webtolk/Dadata
 * @author        WebTolk
 * @copyright     Copyright (c) 2026 WebTolk.
 * @version       __DEPLOY_VERSION__
 * @license       GNU General Public License version 3 or later.
 * @link          https://web-tolk.ru
 */

declare(strict_types=1);

namespace Webtolk\Dadata\Dto;

use stdClass;

\defined('_JEXEC') or die;

final class CleanedValue
{
    /** @var array<string, mixed> Fields supplied by DaData Cleaner. */
    public readonly array $fields;

    /**
     * Record the Cleaner field type and retain all fields returned for the value.
     *
     * @param   string    $type  The normalised Cleaner field type.
     * @param   stdClass  $data  The decoded result for the value.
     *
     * @since   1.0.0
     */
    public function __construct(public readonly string $type, stdClass $data)
    {
        $this->fields = get_object_vars($data);
    }
}
