<?php
/**
 * An address suggestion with its data.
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

final class AddressSuggestion
{
    public readonly ?string $value;
    public readonly ?string $unrestrictedValue;
    public readonly ?AddressSuggestionData $data;

    /**
     * Map an address suggestion and its optional structured address data.
     *
     * @param   stdClass  $suggestion  The decoded address suggestion from DaData.
     *
     * @since   1.0.0
     *
     * @throws  \TypeError  If a supplied value or address field has an incompatible type.
     */
    public function __construct(stdClass $suggestion)
    {
        $this->value = $suggestion->value ?? null;
        $this->unrestrictedValue = $suggestion->unrestricted_value ?? null;
        $this->data = isset($suggestion->data) ? new AddressSuggestionData($suggestion->data) : null;
    }
}
