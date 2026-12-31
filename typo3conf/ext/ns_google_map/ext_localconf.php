<?php

declare(strict_types=1);

defined('TYPO3') || die('Access denied.');

use Nitsan\NsGoogleMap\Utility\MapUtility;
use TYPO3\CMS\Extbase\Utility\ExtensionUtility;
use Nitsan\NsGoogleMap\Controller\AddressController;

ExtensionUtility::configurePlugin(
    'NsGoogleMap',
    'Map',
    [
        AddressController::class => 'list,find',
    ],
    // non-cacheable actions
    [
        AddressController::class => '',
    ],
    ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT
);

$GLOBALS['TYPO3_CONF_VARS']['SYS']['formEngine']['nodeRegistry'][1549261866] = [
    'nodeName' => 'MapUtility',
    'priority' => 70,
    'class' => MapUtility::class,
];
