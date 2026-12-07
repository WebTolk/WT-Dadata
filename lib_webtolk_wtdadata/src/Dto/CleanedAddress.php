<?php
/**
 * A standardized address and its quality codes.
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

final class CleanedAddress
{
    public readonly ?string $source;
    public readonly ?string $result;
    public readonly ?string $fiasId;
    public readonly ?string $postalCode;
    public readonly ?int $qc;
    public readonly ?int $qcGeo;
    public readonly ?int $qcComplete;
    public readonly ?int $qcHouse;

    /** @var array<string, mixed> Address fields supplied by DaData Cleaner. */
    public readonly array $fields;

    /**
     * Map the standardised address and its quality codes while retaining every response field.
     *
     * @param   stdClass  $data  The decoded address result from DaData Cleaner.
     *
     * @since   1.0.0
     *
     * @throws  \TypeError  If a supplied address field or quality code has an incompatible type.
     */
    public function __construct(stdClass $data)
    {
        $this->source = $data->source ?? null;
        $this->result = $data->result ?? null;
        $this->fiasId = $data->fias_id ?? null;
        $this->postalCode = $data->postal_code ?? null;
        $this->qc = $data->qc ?? null;
        $this->qcGeo = $data->qc_geo ?? null;
        $this->qcComplete = $data->qc_complete ?? null;
        $this->qcHouse = $data->qc_house ?? null;
        $this->fields = get_object_vars($data);
    }
}
