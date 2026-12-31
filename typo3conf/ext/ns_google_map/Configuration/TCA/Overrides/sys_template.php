<?php

declare(strict_types=1);

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

defined('TYPO3') or die();

$extKey = 'ns_google_map';
if (ExtensionManagementUtility::isLoaded('ns_license')) {
    ExtensionManagementUtility::addStaticFile(
        $extKey,
        'Configuration/TypoScript',
        'Google Map'
    );
}
