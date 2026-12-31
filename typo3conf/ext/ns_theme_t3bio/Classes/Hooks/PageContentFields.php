<?php
namespace NITSAN\NsThemeT3Bio\Hooks;

/**
 * Hooks for ke_search
 */
class PageContentFields {
	public function modifyPageContentFields(&$fields) {
		$fields = 'uid, pid, header, bodytext, pi_flexform, CType, sys_language_uid, header_layout, fe_group, file_collections, filelink_sorting';
	}

	public function modifyContentFromContentElement(&$bodytext, &$ttContentRow) {
		$bodytext = $ttContentRow['pi_flexform'];
	}

	public function modifyPagesIndexEntry(&$uid, &$pageContent, &$tags, &$cachedPageRecords, &$additionalFields) {
		$tags .= '#' . $cachedPageRecords[0][$uid]['backend_layout'] . '#';
	}

	public function modifyFlexFormData(&$conf, &$cObj, &$piVars) {
		$piVars['sortByDir'] = 'asc';
	}
}
