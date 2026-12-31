<?php
// Let's configuration of this extension from "Extension Manager"
$GLOBALS['TYPO3_CONF_VARS']['EXTCONF'][$_EXTKEY] = unserialize(isset($_EXTCONF));
$GLOBALS['TYPO3_CONF_VARS']['EXTCONF']['ke_search']['modifyPageContentFields'][] = NITSAN\NsThemeT3Bio\Hooks\PageContentFields::class;
$GLOBALS['TYPO3_CONF_VARS']['EXTCONF']['ke_search']['modifyContentFromContentElement'][] = NITSAN\NsThemeT3Bio\Hooks\PageContentFields::class;

\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addPageTSConfig('<INCLUDE_TYPOSCRIPT: source="FILE:EXT:ns_theme_t3bio/Configuration/PageTSconfig/setup.typoscript">');
$GLOBALS['TYPO3_CONF_VARS']['EXT']['news']['classes']['Domain/Model/News'][] = 'ns_theme_t3bio';


	//$GLOBALS['TYPO3_CONF_VARS']['SC_OPTIONS']['t3lib/class.t3lib_pagerenderer.php']['render-preProcess']['t3bio'] = \NITSAN\NsThemeT3Bio\Hooks\RenderPreProcessorHook::class . '->renderPreProcessorProc';


// Caching the pages - default expire 3600 seconds
if (!is_array(isset($GLOBALS['TYPO3_CONF_VARS']['SYS']['caching']['cacheConfigurations']['ns_theme_t3bio']))) {
	$GLOBALS['TYPO3_CONF_VARS']['SYS']['caching']['cacheConfigurations']['ns_theme_t3bio'] = [
		'frontend' => \TYPO3\CMS\Core\Cache\Frontend\VariableFrontend::class,
		'backend' => \TYPO3\CMS\Core\Cache\Backend\FileBackend::class,
		'options' => [
			'defaultLifetime' => 0,
		],
	];
}

// Let's add default PageTS for "Form"
$GLOBALS['TYPO3_CONF_VARS']['RTE']['Presets']['default'] = 'EXT:ns_theme_t3bio/Configuration/RTE/Default.yaml';

$GLOBALS['TYPO3_CONF_VARS']['SC_OPTIONS'][\TYPO3\CMS\Core\Configuration\FlexForm\FlexFormTools::class]['flexParsing'][] = \NITSAN\NsThemeT3Bio\Hooks\FlexFormHook::class;
