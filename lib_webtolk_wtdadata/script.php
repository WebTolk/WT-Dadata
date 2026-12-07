<?php
/**
 * @package       WT Dadata library package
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
use Joomla\Filesystem\File;
use Joomla\Filesystem\Folder;
use Joomla\Filesystem\Path;

return new class () implements ServiceProviderInterface {
    /**
     * Register the library's installer script with Joomla's DI container.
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
                 * Prefix of the library's installer language keys.
                 *
                 * @var    string
                 * @since  1.0.0
                 */
                private const LANGUAGE_PREFIX = 'LIB_WEBTOLK_DADATA';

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
                 * Remove the library layouts declared in the manifest.
                 *
                 * @param   InstallerAdapter  $adapter  The Joomla installer adapter invoking this hook.
                 *
                 * @return  boolean  True if the declared layouts were removed or already absent.
                 *
                 * @since   1.0.0
                 */
                public function uninstall(InstallerAdapter $adapter): bool
                {
                    $files = $this->getLayoutFiles($adapter);

                    foreach ($files as $file) {
                        if (is_file($file['dest']) && !File::delete($file['dest'])) {
                            return false;
                        }

                        // Remove the directory only when it is empty.
                        @rmdir(\dirname($file['dest']));
                    }

                    if ($files !== []) {
                        @rmdir(JPATH_SITE . '/layouts/' . (string) $adapter->getManifest()->layouts['destination']);
                    }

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
                 * Install or update the library's layouts in the Joomla site layout directory.
                 *
                 * @param   string            $type     The Joomla action, such as install, discover_install, update or
                 *                                      uninstall.
                 * @param   InstallerAdapter  $adapter  The Joomla installer adapter invoking this hook.
                 *
                 * @return  boolean  True if the layout files were installed successfully.
                 *
                 * @since   1.0.0
                 * @throws  \RuntimeException  If Joomla cannot install the layout files.
                 */
                public function postflight(string $type, InstallerAdapter $adapter): bool
                {
                    if ($type === 'uninstall') {
                        return true;
                    }

                    $installer = $adapter->getParent();
                    $files = $this->getLayoutFiles($adapter);

                    foreach ($files as $file) {
                        $directory = \dirname($file['dest']);

                        if (!Folder::create($directory)) {
                            throw new \RuntimeException(
                                Text::sprintf('JLIB_INSTALLER_ABORT_CREATE_DIRECTORY', $adapter->getManifest()->name, $directory)
                            );
                        }
                    }

                    if ($files !== [] && $installer->copyFiles($files, true) === false) {
                        throw new \RuntimeException(
                            Text::sprintf('JLIB_INSTALLER_ABORT_LIB_COPY_FILES', $adapter->getManifest()->libraryname)
                        );
                    }

                    return true;
                }

                /**
                 * Resolve the packaged layout files and their installed paths.
                 *
                 * @param   InstallerAdapter  $adapter  The adapter for the library being installed or removed.
                 *
                 * @return  list<array{src: string, dest: string}>  The files declared in the layout section.
                 *
                 * @since   1.0.0
                 */
                private function getLayoutFiles(InstallerAdapter $adapter): array
                {
                    $manifest = $adapter->getManifest();

                    if (!isset($manifest->layouts)) {
                        return [];
                    }

                    $layouts = $manifest->layouts;
                    $source = $adapter->getParent()->getPath('source') . '/' . (string) $layouts['folder'];
                    $destination = JPATH_SITE . '/layouts/' . (string) $layouts['destination'];
                    $libraryLayouts = JPATH_SITE . '/layouts/libraries/' . (string) $manifest->libraryname;
                    $files = [];

                    foreach ($layouts->filename as $filename) {
                        $files[] = [
                            'src' => Path::check($source . '/' . $filename, $source . '/'),
                            'dest' => Path::check($destination . '/' . $filename, $libraryLayouts . '/'),
                        ];
                    }

                    return $files;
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
