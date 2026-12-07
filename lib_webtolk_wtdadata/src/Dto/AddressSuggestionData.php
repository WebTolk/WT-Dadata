<?php
/**
 * Address fields returned by suggestions and lookup.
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

final class AddressSuggestionData
{
    public readonly ?string $fiasId;
    public readonly ?string $kladrId;
    public readonly ?string $postalCode;
    public readonly ?string $region;
    public readonly ?string $city;
    public readonly ?string $street;
    public readonly ?string $house;
    public readonly ?string $flat;

    /** @var array<string, mixed> Address fields supplied by DaData. */
    public readonly array $fields;

    /**
     * Map common address fields and retain the complete DaData payload.
     *
     * @param   stdClass  $data  The data object from an address suggestion or IP lookup.
     *
     * @since   1.0.0
     *
     * @throws  \TypeError  If a supplied address field has an incompatible type.
     */
    public function __construct(stdClass $data)
    {
        $this->fiasId = $data->fias_id ?? null;
        $this->kladrId = $data->kladr_id ?? null;
        $this->postalCode = $data->postal_code ?? null;
        $this->region = $data->region ?? null;
        $this->city = $data->city ?? null;
        $this->street = $data->street ?? null;
        $this->house = $data->house ?? null;
        $this->flat = $data->flat ?? null;
        $this->fields = get_object_vars($data);
    }
}
