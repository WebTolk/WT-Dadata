<?php
/**
 * Registers the WT Dadata settings plugin with Joomla.
 * @package       WT Dadata library package
 * @subpackage    plg_system_wtdadata
 * @author        WebTolk
 * @copyright     Copyright (c) 2026 WebTolk.
 * @version       __DEPLOY_VERSION__
 * @license       GNU General Public License version 3 or later.
 * @link          https://web-tolk.ru
 */

declare(strict_types=1);

use Joomla\CMS\Extension\PluginInterface;
use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use Joomla\Event\DispatcherInterface;
use Webtolk\Plugin\System\Wtdadata\Extension\Wtdadata;

\defined('_JEXEC') or die;

return new class () implements ServiceProviderInterface {
    /**
     * Register the settings plugin as a Joomla service.
     *
     * @param   Container  $container  The plugin dependency injection container.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    public function register(Container $container): void
    {
        $container->set(
            PluginInterface::class,
            static function (Container $container): PluginInterface {
                $dispatcher = $container->get(DispatcherInterface::class);
                $config = (array) PluginHelper::getPlugin('system', 'wtdadata');
                $plugin = new Wtdadata($dispatcher, $config);
                $plugin->setApplication(Factory::getApplication());

                return $plugin;
            },
        );
    }
};
