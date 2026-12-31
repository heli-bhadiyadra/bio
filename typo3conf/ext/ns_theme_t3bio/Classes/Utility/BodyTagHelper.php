<?php
namespace NITSAN\NsThemeT3Bio\Utility;

use Throwable;
use TYPO3\CMS\Core\Attribute\AsAllowedCallable;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Core\Utility\PathUtility;
use TYPO3\CMS\Extbase\Configuration\ConfigurationManagerInterface;

class BodyTagHelper
{
    /**
     * @var \TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer
     */
    public $cObj;

    #[AsAllowedCallable]
    public function buildBodyTag(): string
    {
        try {
            $configurationManager = GeneralUtility::makeInstance(ConfigurationManagerInterface::class);
            $extensions = $configurationManager->getConfiguration(
                ConfigurationManagerInterface::CONFIGURATION_TYPE_FULL_TYPOSCRIPT
            );
            $pluginSettings = $extensions['plugin.']['ns_theme_t3bio.']['settings.'] ?? [];

            $bodyClass = '';
            $style = '';

            if (!empty($pluginSettings['primary-color'])) {
                $style .= '; --primary-color:' . $pluginSettings['primary-color'];
            }
            if (!empty($pluginSettings['secondary-color'])) {
                $style .= '; --secondary-color:' . $pluginSettings['secondary-color'];
            }
            if (!empty($pluginSettings['body-color'])) {
                $style .= '; --body-color:' . $pluginSettings['body-color'];
            }
            if (!empty($pluginSettings['text-color'])) {
                $style .= '; --text-color:' . $pluginSettings['text-color'];
            }
            if (!empty($pluginSettings['boxedLayout'])) {
                $style .= '; boxedLayout:' . $pluginSettings['boxedLayout'];
            }
            if (!empty($pluginSettings['body-font-size'])) {
                $style .= '; --font-size:' . $pluginSettings['body-font-size'];
            }
            if (!empty($pluginSettings['body-line-height'])) {
                $style .= '; --line-height:' . $pluginSettings['body-line-height'];
            }
            if (!empty($pluginSettings['site-fonts'])) {
                $style .= '; --site-fonts:' . $pluginSettings['site-fonts'];
            }

            return '<body class="' . $bodyClass . '" style="' . $style . '">';
        } catch (Throwable) {
            return '<body>';
        }
    }

    public function getPath($path, $extName): string
    {
        $publicPath = sprintf('EXT:%s/Resources/Public/%s', $extName, ltrim((string)$path, '/'));
        $uri = PathUtility::getPublicResourceWebPath($publicPath);
        return substr($uri, 1);
    }
}
