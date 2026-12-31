<?php
call_user_func(function () {
	$locallang_db = '';
	if (defined('ALL_COMPONENTS')) {
		// Get Components from ext_localconf.php
		$allComponents = constant('ALL_COMPONENTS');

		// Adding each components
		foreach ($allComponents as $extKey => $extValue) {
			foreach ($extValue as $key => $theComponent) {
				$tcaComponent = [
					'showitem' => '
                        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
                    --palette--;;general,
                    header,pi_flexform;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:header.ALT.div_formlabel,
                --div--;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:tabs.appearance,
                    --palette--;;frames,
                    --palette--;;appearanceLinks,
                        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:language,
                            --palette--;;language,
                        --div--;LLL:EXT:' . $extKey . '/Resources/Private/Language/locallang_db.xlf:palette.access,
                        --palette--;LLL:EXT:' . $extKey . '/Resources/Private/Language/locallang_db.xlf:palette.access;access,
                    ',
				];
				$GLOBALS['TCA']['tt_content']['types'][$theComponent] = $tcaComponent;
			}
		}

	}

	// Container related configuration
	if (TYPO3\CMS\Core\Utility\ExtensionManagementUtility::isLoaded('container')) {
		$container = \TYPO3\CMS\Core\Utility\GeneralUtility::makeInstance(\B13\Container\Tca\Registry::class);

		$grids = ['ns_base_container', 'ns_base_2Cols', 'ns_base_3Cols', 'ns_base_4Cols'];
		foreach ($grids as $grid) {
			\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addPiFlexFormValue(
				'',
				'FILE:EXT:ns_theme_t3bio/Configuration/FlexForms/Container/' . $grid . '.xml',
				$grid
			);
			$GLOBALS['TCA']['tt_content']['types'][$grid]['showitem'] = '
                        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
                            --palette--;;general,
                            header,pi_flexform;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:header.ALT.div_formlabel,
                        --div--;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:tabs.appearance,
                            --palette--;;frames,
                            --palette--;;appearanceLinks,
                            media,
                        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:language,
                            --palette--;;language,
                        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
                            --palette--;;hidden,
                            --palette--;;access,
                        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:categories,
                            categories,
                        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:notes,
                            rowDescription,
                        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:extended,
                        ';
		}
	}
});
