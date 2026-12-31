<?php
$ll = 'LLL:EXT:news/Resources/Private/Language/locallang_db.xlf:';
/**
 * Add new fields to news table
 */
$tmpNewsColumns = [
	'color' => [
		'exclude' => 1,
		'label' => 'color',
		'config' => [
			'type' => 'input',
			'renderType' => 'colorpicker',
			'size' => 10,
		],
	],
];

\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTCAcolumns('tx_news_domain_model_news', $tmpNewsColumns, true);
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addToAllTCAtypes('tx_news_domain_model_news', 'color', '', 'after:fal_media');
