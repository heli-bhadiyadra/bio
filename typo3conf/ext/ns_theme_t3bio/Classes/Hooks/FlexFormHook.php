<?php

namespace NITSAN\NsThemeT3Bio\Hooks;

use TYPO3\CMS\Core\Utility\GeneralUtility;

class FlexFormHook
{
	/**
	 * @param array $dataStructure
	 * @param array $identifier
	 * @return array
	 */
	public function parseDataStructureByIdentifierPostProcess(array $dataStructure, array $identifier): array
	{
		if (($identifier['type'] ?? '') === 'tca'
			&& ($identifier['tableName'] ?? '') === 'tt_content'
			&& ($identifier['dataStructureKey'] ?? '') === 'news_pi1,list'
		) {
			$file = GeneralUtility::getFileAbsFileName('EXT:ns_theme_t3bio/Configuration/FlexForms/News/Flexform.xml');
			if ($file && is_file($file)) {
				$content = file_get_contents($file);
				if ($content) {
					$dataStructure['sheets']['extraEntry'] = GeneralUtility::xml2array($content);
				}
			}
		}
		return $dataStructure;
	}
}
