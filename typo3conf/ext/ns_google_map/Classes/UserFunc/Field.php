<?php

declare(strict_types=1);

namespace Nitsan\NsGoogleMap\UserFunc;

use TYPO3\CMS\Extbase\Utility\LocalizationUtility;

class Field
{
    /**
     * @param array $config Configuration Array
     * @return void
     */
    public function listOptions(array &$config): void
    {
        $key = $config['row']['settings.controlstyle'];
        if ($key[0] != 'DROPDOWN_MENU') {
            $additionalOptions = [
                [LocalizationUtility::translate('LLL:EXT:ns_google_map/Resources/Private/Language/locallang_db.xlf:tx_nsgooglemap_map.flexform.controlposition.7'), 'LEFT_BOTTOM'],
                [LocalizationUtility::translate('LLL:EXT:ns_google_map/Resources/Private/Language/locallang_db.xlf:tx_nsgooglemap_map.flexform.controlposition.8'), 'RIGHT_BOTTOM'],
                [LocalizationUtility::translate('LLL:EXT:ns_google_map/Resources/Private/Language/locallang_db.xlf:tx_nsgooglemap_map.flexform.controlposition.9'), 'BOTTOM_CENTER'],
                [LocalizationUtility::translate('LLL:EXT:ns_google_map/Resources/Private/Language/locallang_db.xlf:tx_nsgooglemap_map.flexform.controlposition.10'), 'BOTTOM_LEFT'],
                [LocalizationUtility::translate('LLL:EXT:ns_google_map/Resources/Private/Language/locallang_db.xlf:tx_nsgooglemap_map.flexform.controlposition.11'), 'BOTTOM_RIGHT'],
            ];
            // Merge additional options with existing options
            $config['items'] = array_merge($config['items'], $additionalOptions);
        }
    }
}
