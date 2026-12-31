<?php

declare(strict_types=1);

use TYPO3\CMS\Core\Resource\File;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

$hide = false;
if (!ExtensionManagementUtility::isLoaded('ns_license')) {
    $hide = true;
}
return [
    'ctrl' => [
        'title' => 'LLL:EXT:ns_google_map/Resources/Private/Language/locallang_db.xlf:tx_nsgooglemap_domain_model_address',
        'label' => 'title',
        'tstamp' => 'tstamp',
        'default_sortby' => 'title ASC',
        'crdate' => 'crdate',
        'sortby' => 'sorting',
        'hideTable' => $hide,
        'versioningWS' => true,
        'languageField' => 'sys_language_uid',
        'transOrigDiffSourceField' => 'l10n_diffsource',
        'delete' => 'deleted',
        'enablecolumns' => [
            'disabled' => 'hidden',
            'starttime' => 'starttime',
            'endtime' => 'endtime',
        ],
        'searchFields' => 'title,address,infocontent,closebyclick,openbyclick,opened,latitude,longitude,map, marker_image',
        'iconfile' => 'EXT:ns_google_map/Resources/Public/Icons/tx_nsgooglemap_domain_model_address.gif',
        'security' => [
            'ignorePageTypeRestriction' => true,
        ],
    ],

    'types' => [
        '0' => [
            'showitem' => 'title,map,marker_image,--palette--;;data,
                    --div--;LLL:EXT:ns_google_map/Resources/Private/Language/locallang_db.xlf:tx_nsgooglemap_domain_model_address.info_window,
                    infocontent,more_info,logo_image,contact,website_link,website_title,maplink,
                    --palette--;LLL:EXT:ns_google_map/Resources/Private/Language/locallang_db.xlf:tx_nsgooglemap_domain_model_address.palettes.interaction;interaction',
            'columnsOverrides' => [
                'infocontent' => [
                    'defaultExtras' => 'richtext:rte_transform[mode=ts_css]',
                ],
            ],
        ],
    ],
    'palettes' => [
        'data' => ['showitem' => 'latitude, longitude, address'],
        'interaction' => ['showitem' => 'openbyclick, closebyclick, opened'],
        'time' => ['showitem' => 'starttime, endtime'],
    ],
    'columns' => [
        'sys_language_uid' => [
            'exclude' => true,
            'label' => 'LLL:EXT:core/Resources/Private/Language/locallang_general.xlf:LGL.language',
            'config' => [
                'type' => 'language',
            ],
        ],
        'l10n_parent' => [
            'displayCond' => 'FIELD:sys_language_uid:>:0',
            'exclude' => true,
            'label' => 'LLL:EXT:lang/locallang_general.xlf:LGL.l18n_parent',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [
                    [
                        'label' => '',
                        'value' => 0,
                    ],
                ],
                'foreign_table' => 'tx_nsgooglemap_domain_model_address',
                'foreign_table_where' => 'AND tx_nsgooglemap_domain_model_address.pid=###CURRENT_PID### AND tx_nsgooglemap_domain_model_address.sys_language_uid IN (-1,0)',
            ],
        ],
        'l10n_diffsource' => [
            'config' => [
                'type' => 'passthrough',
            ],
        ],
        't3ver_label' => [
            'label' => 'LLL:EXT:lang/locallang_general.xlf:LGL.versionLabel',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'max' => 255,
            ],
        ],
        'hidden' => [
            'exclude' => true,
            'label' => 'LLL:EXT:lang/locallang_general.xlf:LGL.hidden',
            'config' => [
                'type' => 'check',
                'items' => [
                    [
                        'label' => '0',
                        'value' => 'LLL:EXT:lang/locallang_core.xlf:labels.enabled',
                    ],
                ],
            ],
        ],
        'starttime' => [
            'exclude' => true,
            'l10n_mode' => 'mergeIfNotBlank',
            'label' => 'LLL:EXT:lang/locallang_general.xlf:LGL.starttime',
            'config' => [
                'type' => 'input',
                'size' => 13,
                'eval' => 'datetime',
                'default' => 0,
            ],
        ],
        'endtime' => [
            'exclude' => true,
            'l10n_mode' => 'mergeIfNotBlank',
            'label' => 'LLL:EXT:lang/locallang_general.xlf:LGL.endtime',
            'config' => [
                'type' => 'input',
                'size' => 13,
                'eval' => 'datetime',
                'default' => 0,
                'range' => [
                    'upper' => mktime(0, 0, 0, 1, 1, 2038),
                ],
            ],
        ],
        'title' => [
            'exclude' => true,
            'label' => 'LLL:EXT:ns_google_map/Resources/Private/Language/locallang_db.xlf:tx_nsgooglemap_domain_model_address.title',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim',
            ],
        ],
        'logo_image' => [
            'exclude' => true,
            'label' => 'LLL:EXT:ns_google_map/Resources/Private/Language/locallang_db.xlf:tx_nsgooglemap_domain_model_address.logoImage',
            'config' => [
                'type' => 'file',
                'maxitems' => 1,
                'allowed' => 'gif,jpg,jpeg,bmp,png,webp,pdf,svg,ai,mp3,wav,mp4,ogg,flac,opus,webm',
                'appearance' => [
                    'fileByUrlAllowed' => false,
                ],
            ],
        ],
        'address' => [
            'exclude' => true,
            'label' => 'LLL:EXT:ns_google_map/Resources/Private/Language/locallang_db.xlf:tx_nsgooglemap_domain_model_address.address',
            'config' => [
                'type' => 'input',
                'eval' => 'trim',
            ],
        ],
        'infocontent' => [
            'exclude' => true,
            'label' => 'LLL:EXT:ns_google_map/Resources/Private/Language/locallang_db.xlf:tx_nsgooglemap_domain_model_address.infocontent',
            'config' => [
                'type' => 'text',
                'cols' => 40,
                'rows' => 15,
                'eval' => 'trim',
                'enableRichtext' => true,
            ],
            'defaultExtras' => 'richtext:rte_transform[mode=ts_css]',
        ],
        'maplink' => [
            'exclude' => true,
            'label' => 'LLL:EXT:ns_google_map/Resources/Private/Language/locallang_db.xlf:tx_nsgooglemap_domain_model_address.maplink',
            'config' => [
                'type' => 'check',
                'default' => 0,
            ],
        ],
        'closebyclick' => [
            'exclude' => true,
            'label' => 'LLL:EXT:ns_google_map/Resources/Private/Language/locallang_db.xlf:tx_nsgooglemap_domain_model_address.closebyclick',
            'config' => [
                'type' => 'check',
                'default' => 0,
            ],
        ],
        'openbyclick' => [
            'exclude' => true,
            'label' => 'LLL:EXT:ns_google_map/Resources/Private/Language/locallang_db.xlf:tx_nsgooglemap_domain_model_address.openbyclick',
            'config' => [
                'type' => 'check',
                'default' => 0,
            ],
        ],
        'opened' => [
            'exclude' => true,
            'label' => 'LLL:EXT:ns_google_map/Resources/Private/Language/locallang_db.xlf:tx_nsgooglemap_domain_model_address.opened',
            'config' => [
                'type' => 'check',
                'default' => 0,
            ],
        ],
        'latitude' => [
            'exclude' => true,
            'label' => 'LLL:EXT:ns_google_map/Resources/Private/Language/locallang_db.xlf:tx_nsgooglemap_domain_model_address.latitude',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'required' => true,
                'eval' => 'trim',
            ],
        ],
        'longitude' => [
            'exclude' => true,
            'label' => 'LLL:EXT:ns_google_map/Resources/Private/Language/locallang_db.xlf:tx_nsgooglemap_domain_model_address.longitude',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'required' => true,
                'eval' => 'trim',
            ],
        ],
        'map' => [
            'exclude' => true,
            'label' => 'LLL:EXT:ns_google_map/Resources/Private/Language/locallang_db.xlf:tx_nsgooglemap_domain_model_address.map',
            'config' => [
                'type' => 'user',
                'userFunc' => 'Nitsan\\NsGoogleMap\\Utility\\MapUtility->render',
                'parameters' => [
                    'longitude' => 'longitude',
                    'latitude' => 'latitude',
                    'address' => 'address',
                ],
            ],
        ],
        'marker_image' => [
            'exclude' => true,
            'label' => 'LLL:EXT:ns_google_map/Resources/Private/Language/locallang_db.xlf:tx_nsgooglemap_domain_model_address.marker_image',
            'config' => [
                'type' => 'file',
                'allowed' => 'gif,jpg,jpeg,bmp,png,webp,pdf,svg,ai,mp3,wav,mp4,ogg,flac,opus,webm',
                'maxitems' => 1,
                'appearance' => [
                    'fileByUrlAllowed' => false,
                ],
            ],
        ],
        'website_link' => [
            'exclude' => true,
            'label' => 'LLL:EXT:ns_google_map/Resources/Private/Language/locallang_db.xlf:tx_nsgooglemap_domain_model_address.website_link',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim',
            ],
        ],
        'website_title' => [
            'exclude' => true,
            'label' => 'LLL:EXT:ns_google_map/Resources/Private/Language/locallang_db.xlf:tx_nsgooglemap_domain_model_address.website_title',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim',
            ],
        ],
        'contact' => [
            'exclude' => true,
            'label' => 'LLL:EXT:ns_google_map/Resources/Private/Language/locallang_db.xlf:tx_nsgooglemap_domain_model_address.contact',
            'config' => [
                'type' => 'text',
                'cols' => 40,
                'rows' => 15,
                'eval' => 'trim',
                'enableRichtext' => true,
            ],
            'defaultExtras' => 'richtext:rte_transform[mode=ts_css]',
        ],
        'more_info' => [
            'exclude' => true,
            'label' => 'LLL:EXT:ns_google_map/Resources/Private/Language/locallang_db.xlf:tx_nsgooglemap_domain_model_address.moreInfo',
            'config' => [
                'type' => 'text',
                'cols' => 40,
                'rows' => 15,
                'eval' => 'trim',
                'enableRichtext' => true,
            ],
            'defaultExtras' => 'richtext:rte_transform[mode=ts_css]',
        ],

    ],
];
