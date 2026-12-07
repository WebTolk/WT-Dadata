<?php
/**
 * A composite Cleaner response in the original column order.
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

final class CleanedRecord
{
    /** @var list<string>|null */
    public readonly ?array $structure;

    /** @var list<list<stdClass>>|null */
    public readonly ?array $data;

    /**
     * Map the response structure and values of a standardised record.
     *
     * @param   stdClass  $record  The decoded record response from DaData Cleaner.
     *
     * @since   1.0.0
     *
     * @throws  \TypeError  If a supplied structure or data property is incompatible with its array type.
     */
    public function __construct(stdClass $record)
    {
        $this->structure = $record->structure ?? null;
        $this->data = $record->data ?? null;
    }
}
