<?php
/**
 * A suggestion with data from the directory queried.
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

final class Suggestion
{
    public readonly ?string $value;
    public readonly ?string $unrestrictedValue;
    public readonly ?stdClass $data;

    /**
     * Map a suggestion and retain the dictionary-specific data object.
     *
     * @param   stdClass  $suggestion  The decoded dictionary suggestion from DaData.
     *
     * @since   1.0.0
     *
     * @throws  \TypeError  If a supplied value or data property has an incompatible type.
     */
    public function __construct(stdClass $suggestion)
    {
        $this->value = $suggestion->value ?? null;
        $this->unrestrictedValue = $suggestion->unrestricted_value ?? null;
        $this->data = $suggestion->data ?? null;
    }
}
