<?php
/**
 * Displays the connection status and account usage in Joomla forms.
 * @package       WT Dadata library package
 * @subpackage    Webtolk/Dadata
 * @author        WebTolk
 * @copyright     Copyright (c) 2026 WebTolk.
 * @version       __DEPLOY_VERSION__
 * @license       GNU General Public License version 3 or later.
 * @link          https://web-tolk.ru
 */

declare(strict_types=1);

namespace Webtolk\Dadata\Fields;

use Joomla\CMS\Factory;
use Joomla\CMS\Form\Field\NoteField;
use Webtolk\Dadata\Api\Profile;
use Webtolk\Dadata\Dadata;
use Webtolk\Dadata\DadataException;

\defined('_JEXEC') or die;

final class AccountinfoField extends NoteField
{
    protected $type = 'Accountinfo';
    protected $layout = 'libraries.webtolk.dadata.fields.accountinfo';

    /**
     * Read the account status and render it without exposing credentials.
     *
     * @return  string  The Joomla form field markup.
     *
     * @since   1.0.0
     */
    protected function getInput(): string
    {
        Factory::getApplication()->getLanguage()->load('lib_webtolk_dadata', JPATH_SITE);

        $data = [
            'message' => 'LIB_WEBTOLK_DADATA_ACCOUNTINFO_UNAVAILABLE',
            'balance' => null,
            'usage' => [],
        ];

        try {
            $profile = (new Dadata())->profile();
            $data['balance'] = $profile->getBalance()->balance;
            $data['message'] = 'LIB_WEBTOLK_DADATA_ACCOUNTINFO_CONNECTED';
            $data['usage'] = $this->getDailyUsage($profile);
        } catch (DadataException $error) {
            if ($error->category === DadataException::CONFIGURATION) {
                $data['message'] = 'LIB_WEBTOLK_DADATA_ACCOUNTINFO_CONFIGURE';
            }
        } catch (\InvalidArgumentException | \RuntimeException) {
            // The status message above is safe for the settings page.
        }

        return $this->getRenderer($this->layout)->render($data);
    }

    /**
     * Map the reported counters to rows and calculate the Suggestions daily limit.
     *
     * @param   Profile  $profile  The authenticated DaData Profile API client.
     *
     * @return  list<array{service: string, used: int|null, remaining: int|null, limit: int|float|null}>
     *
     * @since   1.0.0
     */
    private function getDailyUsage(Profile $profile): array
    {
        try {
            $statistics = $profile->getDailyStats();
        } catch (DadataException) {
            return [];
        }

        $services = is_object($statistics->services ?? null) ? get_object_vars($statistics->services) : [];
        $remaining = is_object($statistics->remaining ?? null) ? get_object_vars($statistics->remaining) : [];
        $rows = [];

        foreach (array_keys($services + $remaining) as $service) {
            $used = $services[$service] ?? null;
            $left = $remaining[$service] ?? null;
            $used = is_int($used) && $used >= 0 ? $used : null;
            $left = is_int($left) && $left >= 0 ? $left : null;

            if ($used === null && $left === null) {
                continue;
            }

            // Paid services' remaining counts are estimates based on the same balance.
            $limit = $service === 'suggestions' && $used !== null && $left !== null ? $used + $left : null;
            $rows[] = ['service' => (string) $service, 'used' => $used, 'remaining' => $left, 'limit' => $limit];
        }

        return $rows;
    }
}
