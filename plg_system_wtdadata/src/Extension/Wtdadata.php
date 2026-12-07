<?php
/**
 * WT Dadata settings plugin.
 * @package       WT Dadata library package
 * @subpackage    plg_system_wtdadata
 * @author        WebTolk
 * @copyright     Copyright (c) 2026 WebTolk.
 * @version       __DEPLOY_VERSION__
 * @license       GNU General Public License version 3 or later.
 * @link          https://web-tolk.ru
 */

declare(strict_types=1);

namespace Webtolk\Plugin\System\Wtdadata\Extension;

use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\Event\SubscriberInterface;

\defined('_JEXEC') or die;

/**
 * Stores the connection settings used by the WT Dadata library.
 *
 * @since  1.0.0
 */
final class Wtdadata extends CMSPlugin implements SubscriberInterface
{
    /**
     * Return the events subscribed to by this settings plugin.
     *
     * @return  array<string, string>  Event names mapped to their handler methods.
     *
     * @since   1.0.0
     */
    public static function getSubscribedEvents(): array
    {
        return [];
    }
}
