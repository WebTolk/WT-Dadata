<?php
/**
 * Installs the WT Dadata Joomla package.
 * @package       WT Dadata library package
 * @subpackage    pkg_wtdadata
 * @version       __DEPLOY_VERSION__
 * @author        Sergey Tolkachyov
 * @copyright     Copyright (c) 2026 Sergey Tolkachyov. All rights reserved.
 * @license       GNU/GPL3 http://www.gnu.org/licenses/gpl-3.0.html
 * @link          https://web-tolk.ru
 * @since         1.0.0
 */

declare(strict_types=1);

defined('_JEXEC') or die;

use Joomla\CMS\Application\CMSApplicationInterface;
use Joomla\CMS\Factory;
use Joomla\CMS\Installer\InstallerAdapter;
use Joomla\CMS\Installer\InstallerScriptInterface;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Version;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;

return new class () implements ServiceProviderInterface {
    /**
     * Register the package's installer script with Joomla's DI container.
     *
     * @param   Container  $container  The installer dependency injection container.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    public function register(Container $container): void
    {
        $container->set(
            InstallerScriptInterface::class,
            new class (Factory::getApplication()) implements InstallerScriptInterface {
                /**
                 * The language key prefix for package installer messages.
                 *
                 * @var    string
                 * @since  1.0.0
                 */
                private const LANGUAGE_PREFIX = 'PKG_WTDADATA';

                private readonly CMSApplicationInterface $app;
                private string $minimumJoomla = '5.0.0';
                private string $minimumPhp = '8.1.0';

                /**
                 * Store the active Joomla application for installer messages.
                 *
                 * @param   CMSApplicationInterface  $app  The active Joomla application.
                 *
                 * @since   1.0.0
                 */
                public function __construct(CMSApplicationInterface $app)
                {
                    $this->app = $app;
                }

                /**
                 * Confirm completion of the Joomla installation hook.
                 *
                 * @param   InstallerAdapter  $adapter  The Joomla installer adapter invoking this hook.
                 *
                 * @return  boolean  True to confirm the hook succeeded.
                 *
                 * @since   1.0.0
                 */
                public function install(InstallerAdapter $adapter): bool
                {
                    return true;
                }

                /**
                 * Confirm completion of the Joomla uninstallation hook.
                 *
                 * @param   InstallerAdapter  $adapter  The Joomla installer adapter invoking this hook.
                 *
                 * @return  boolean  True to confirm the hook succeeded.
                 *
                 * @since   1.0.0
                 */
                public function uninstall(InstallerAdapter $adapter): bool
                {
                    return true;
                }

                /**
                 * Confirm completion of the Joomla update hook.
                 *
                 * @param   InstallerAdapter  $adapter  The Joomla installer adapter invoking this hook.
                 *
                 * @return  boolean  True to confirm the hook succeeded.
                 *
                 * @since   1.0.0
                 */
                public function update(InstallerAdapter $adapter): bool
                {
                    return true;
                }

                /**
                 * Check the Joomla and PHP versions before an installer operation.
                 *
                 * @param   string            $type     The Joomla action, such as install, discover_install, update or
                 *                                      uninstall.
                 * @param   InstallerAdapter  $adapter  The Joomla installer adapter invoking this hook.
                 *
                 * @return  boolean  True if both minimum versions are satisfied.
                 *
                 * @since   1.0.0
                 */
                public function preflight(string $type, InstallerAdapter $adapter): bool
                {
                    return $this->checkCompatible();
                }

                /**
                 * Queue the package's translated installer summary in the administrator application.
                 *
                 * @param   string            $type     The Joomla action, such as install, discover_install, update or
                 *                                      uninstall.
                 * @param   InstallerAdapter  $adapter  The Joomla installer adapter invoking this hook.
                 *
                 * @return  boolean  True to confirm the hook succeeded.
                 *
                 * @since   1.0.0
                 */
                public function postflight(string $type, InstallerAdapter $adapter): bool
                {
                    if (!$this->app->isClient('administrator')) {
                        return true;
                    }

                    $smile = '';
                    $footer = '';

                    if ($type !== 'uninstall') {
                        $smiles = ['&#9786;', '&#128512;', '&#128521;', '&#128525;', '&#128526;', '&#128522;', '&#128591;'];
                        $smile  = $smiles[array_rand($smiles)];

                        $footerKey = self::LANGUAGE_PREFIX . '_FOOTER';
                        $language = $this->app->getLanguage();
                        $footer = $language?->hasKey($footerKey) ? Text::_($footerKey) : '';
                    }

                    $typeUpper = strtoupper($type);
                    $html      = '
					<div class="row m-0">
						<div class="col-12 col-md-8 p-0 pe-2">
							<h2>' . $smile . ' ' . Text::_(self::LANGUAGE_PREFIX . '_AFTER_' . $typeUpper) . ' <br/>' . Text::_(self::LANGUAGE_PREFIX) . '</h2>
							' . Text::_(self::LANGUAGE_PREFIX . '_XML_DESCRIPTION') . '
							' . Text::_(self::LANGUAGE_PREFIX . '_WHATS_NEW') . '
							' . $footer . '
						</div>
						<div class="col-12 col-md-4 p-0 d-flex flex-column justify-content-start">
							<img width="180" src="https://web-tolk.ru/web_tolk_logo_wide.png" alt="WebTolk">
							<p>Joomla Extensions</p>
							<p class="btn-group">
								<a class="btn btn-sm btn-outline-primary" href="https://web-tolk.ru" target="_blank" rel="noopener noreferrer">https://web-tolk.ru</a>
								<a class="btn btn-sm btn-outline-primary" href="mailto:info@web-tolk.ru"><i class="icon-envelope"></i> info@web-tolk.ru</a>
							</p>
							<div class="btn-group-vertical mb-3 web-tolk-btn-links" role="group" aria-label="WebTolk community links">
								<a class="btn btn-danger text-white w-100" href="https://t.me/joomlaru" target="_blank" rel="noopener noreferrer">' . Text::_(self::LANGUAGE_PREFIX . '_JOOMLARU_TELEGRAM_CHAT') . '</a>
								<a class="btn btn-primary text-white w-100" href="https://t.me/webtolkru" target="_blank" rel="noopener noreferrer">' . Text::_(self::LANGUAGE_PREFIX . '_WEBTOLK_TELEGRAM_CHANNEL') . '</a>
								<a class="btn btn-success text-white w-100" href="https://max.ru/join/LChBfwGDmArJpK6--oS0qVAJA1WdRk0OPXciwryF4ZY" target="_blank" rel="noopener noreferrer">' . Text::_(self::LANGUAGE_PREFIX . '_MAX_CHANNEL') . '</a>
							</div>
							' . Text::_(self::LANGUAGE_PREFIX . '_MAYBE_INTERESTING') . '
						</div>
					</div>';

                    $this->app->enqueueMessage($html, 'info');

                    return true;
                }

                /**
                 * Check the minimum versions and report an incompatibility in the administrator application.
                 *
                 * @return  boolean  True on Joomla 5.0.0 or later with PHP 8.1.0 or later.
                 *
                 * @since   1.0.0
                 */
                private function checkCompatible(): bool
                {
                    if (!(new Version())->isCompatible($this->minimumJoomla)) {
                        $this->app->enqueueMessage(
                            Text::sprintf(self::LANGUAGE_PREFIX . '_ERROR_COMPATIBLE_JOOMLA', $this->minimumJoomla),
                            'error'
                        );

                        return false;
                    }

                    if (!(version_compare(PHP_VERSION, $this->minimumPhp) >= 0)) {
                        $this->app->enqueueMessage(
                            Text::sprintf(self::LANGUAGE_PREFIX . '_ERROR_COMPATIBLE_PHP', $this->minimumPhp),
                            'error'
                        );

                        return false;
                    }

                    return true;
                }
            }
        );
    }
};
