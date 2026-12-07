<?php
/**
 * The DaData account balance in rubles.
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

\defined('_JEXEC') or die;

final class Balance
{
    /**
     * Create an account balance result.
     *
     * @param   integer|float  $balance  The account balance in Russian roubles.
     *
     * @since   1.0.0
     */
    public function __construct(public readonly int|float $balance)
    {
    }
}
