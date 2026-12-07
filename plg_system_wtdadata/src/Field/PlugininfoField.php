<?php
/**
 * Displays WebTolk plugin information in Joomla forms.
 * @package       WT Dadata library package
 * @subpackage    plg_system_wtdadata
 * @author        WebTolk
 * @copyright     Copyright (c) 2026 WebTolk.
 * @version       __DEPLOY_VERSION__
 * @license       GNU General Public License version 3 or later.
 * @link          https://web-tolk.ru
 */

declare(strict_types=1);

namespace Webtolk\Plugin\System\Wtdadata\Field;

use Joomla\CMS\Form\Field\NoteField;
use Joomla\CMS\Installer\Installer;
use Joomla\CMS\Language\Text;

\defined('_JEXEC') or die;

final class PlugininfoField extends NoteField
{
    protected $type = 'Plugininfo';

    /**
     * Render the WebTolk identity and the installed plugin version.
     *
     * @return  string  The Joomla form field markup.
     *
     * @since   1.0.0
     */
    protected function getInput(): string
    {
        $manifest = Installer::parseXMLInstallFile(dirname(__DIR__, 2) . '/wtdadata.xml');
        $version = htmlspecialchars($manifest['version'] ?? '', ENT_QUOTES, 'UTF-8');
        $description = htmlspecialchars(Text::_('PLG_SYSTEM_WTDADATA_XML_DESCRIPTION'), ENT_QUOTES, 'UTF-8');
        $badge = $version !== '' ? '<span class="badge bg-success me-2">v' . $version . '</span>' : '';

        return '<div class="d-flex flex-wrap align-items-center gap-3 shadow-sm p-3">'
            . '<a href="https://web-tolk.ru" target="_blank" rel="noopener noreferrer">'
            . '<img width="180" src="https://web-tolk.ru/web_tolk_logo_wide.png" alt="WebTolk">'
            . '</a><div>' . $badge . $description . '</div></div>';
    }
}
