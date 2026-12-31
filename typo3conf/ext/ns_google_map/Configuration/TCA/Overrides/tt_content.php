<?php

declare(strict_types=1);

use Nitsan\NsGoogleMap\Utility\MapUtility;
use TYPO3\CMS\Extbase\Utility\ExtensionUtility;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

defined('TYPO3') or die();

$extKey = 'ns_google_map';

$fields = [
    'map' => [
        'exclude' => true,
        'label' => 'LLL:EXT:ns_google_map/Resources/Private/Language/locallang_db.xlf:tx_nsgooglemap_domain_model_address.map',
        'config' => [
            'type' => 'user',
            'userFunc' => MapUtility::class . '->render',
            'renderType' => 'MapUtility',
            'parameters' => [
                'longitude' => 'longitude',
                'latitude' => 'latitude',
                'address' => 'address',
            ],
        ],
    ],
];

ExtensionManagementUtility::addTCAcolumns('tx_nsgooglemap_domain_model_address', $fields);
// register plugin
$ctypeKey = ExtensionUtility::registerPlugin(
    'NsGoogleMap',
    'Map',
    'Google Map'
);
// Flexform
ExtensionManagementUtility::addToAllTCAtypes(
    'tt_content',
    '--div--;Configuration,pi_flexform,pages',
    $ctypeKey,
    'after:subheader',
);

// @extensionScannerIgnoreLine
ExtensionManagementUtility::addPiFlexFormValue(
    '*',
    'FILE:EXT:ns_google_map/Configuration/FlexForms/FlexForm.xml',
    $ctypeKey,
);
