<?php
/**
 * Renders the DaData connection status, balance and request counts in Joomla forms.
 * @package       WT Dadata library package
 * @subpackage    Webtolk/Dadata
 * @author        WebTolk
 * @copyright     Copyright (c) 2026 WebTolk.
 * @version       __DEPLOY_VERSION__
 * @license       GNU General Public License version 3 or later.
 * @link          https://web-tolk.ru
 */

declare(strict_types=1);

use Joomla\CMS\Language\Text;

\defined('_JEXEC') or die;

$balance = $displayData['balance'];
$rows = $displayData['usage'];
$hasLimit = array_filter($rows, static fn (array $row): bool => $row['limit'] !== null) !== [];
$hasRemaining = array_filter($rows, static fn (array $row): bool => $row['remaining'] !== null) !== [];
$formatCount = static fn (int|float|null $value): string => $value === null ? '—' : number_format($value, 0, '.', ' ');
$serviceLabels = [
    'clean' => 'LIB_WEBTOLK_DADATA_SERVICE_CLEAN',
    'company' => 'LIB_WEBTOLK_DADATA_SERVICE_COMPANY',
    'merging' => 'LIB_WEBTOLK_DADATA_SERVICE_MERGING',
    'suggestions' => 'LIB_WEBTOLK_DADATA_SERVICE_SUGGESTIONS',
];
?>
<div class="wtdadata-accountinfo">
    <div class="alert alert-<?php echo $balance === null ? 'warning' : 'success'; ?>" role="status">
        <?php echo Text::_($displayData['message']); ?>
    </div>
    <?php if ($balance !== null) : ?>
        <p><strong><?php echo Text::_('LIB_WEBTOLK_DADATA_ACCOUNTINFO_BALANCE'); ?></strong>
            <?php echo Text::sprintf('LIB_WEBTOLK_DADATA_ACCOUNTINFO_BALANCE_RUB', number_format($balance, 2, '.', ' ')); ?></p>
        <?php if ($rows === []) : ?>
            <p class="text-muted"><?php echo Text::_('LIB_WEBTOLK_DADATA_ACCOUNTINFO_NO_STATS'); ?></p>
        <?php else : ?>
            <div class="table-responsive">
                <table class="table table-sm">
                    <caption class="caption-top"><?php echo Text::_('LIB_WEBTOLK_DADATA_ACCOUNTINFO_USAGE'); ?></caption>
                    <thead>
                        <tr>
                            <th scope="col"><?php echo Text::_('LIB_WEBTOLK_DADATA_ACCOUNTINFO_SERVICE'); ?></th>
                            <th scope="col" class="text-end"><?php echo Text::_('LIB_WEBTOLK_DADATA_ACCOUNTINFO_USED'); ?></th>
                            <?php if ($hasRemaining) : ?>
                                <th scope="col" class="text-end"><?php echo Text::_('LIB_WEBTOLK_DADATA_ACCOUNTINFO_REMAINING'); ?></th>
                            <?php endif; ?>
                            <?php if ($hasLimit) : ?>
                                <th scope="col" class="text-end"><?php echo Text::_('LIB_WEBTOLK_DADATA_ACCOUNTINFO_LIMIT'); ?></th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rows as $row) : ?>
                            <?php $service = isset($serviceLabels[$row['service']]) ? Text::_($serviceLabels[$row['service']]) : $row['service']; ?>
                            <tr>
                                <th scope="row"><?php echo htmlspecialchars($service, ENT_QUOTES, 'UTF-8'); ?></th>
                                <td class="text-end"><?php echo $formatCount($row['used']); ?></td>
                                <?php if ($hasRemaining) : ?>
                                    <td class="text-end"><?php echo $formatCount($row['remaining']); ?></td>
                                <?php endif; ?>
                                <?php if ($hasLimit) : ?>
                                    <td class="text-end"><?php echo $formatCount($row['limit']); ?></td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php if ($hasRemaining) : ?>
                <p class="small text-muted"><?php echo Text::_('LIB_WEBTOLK_DADATA_ACCOUNTINFO_REMAINING_NOTE'); ?></p>
            <?php endif; ?>
        <?php endif; ?>
    <?php endif; ?>
</div>
