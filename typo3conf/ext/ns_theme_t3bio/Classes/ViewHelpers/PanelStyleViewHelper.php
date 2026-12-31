<?php

namespace NITSAN\NsThemeT3Bio\ViewHelpers;

use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

class PanelStyleViewHelper extends AbstractViewHelper
{
    public function initializeArguments(): void
    {
        $this->registerArgument('style', 'string', 'variable', true);
    }

    public function render(): string
    {
        $style = (string)($this->arguments['style'] ?? '');
        $request = $GLOBALS['TYPO3_REQUEST'] ?? null;

        $settings = [];
        if ($request !== null) {
            $frontendTypoScript = $request->getAttribute('frontend.typoscript');
            if ($frontendTypoScript !== null) {
                $setup = $frontendTypoScript->getSetupArray();
                $settings = $setup['plugin.']['ns_theme_t3bio.']['settings.'] ?? [];
            }
        }

        $urlParam = null;
        if ($request !== null) {
            $urlParam = ($request->getParsedBody()['tx_style'] ?? null)
                ?? ($request->getQueryParams()['tx_style'] ?? null);
        }

        if (is_array($urlParam)) {
            if (($urlParam['reset'] ?? null) == 1) {
                unset($_SESSION['t3bioStyle']);
                return (string)($settings[$style] ?? '');
            }
            return (string)($urlParam[$style] ?? ($settings[$style] ?? ''));
        }

        if (isset($_SESSION['t3bioStyle'][$style]) && $_SESSION['t3bioStyle'][$style] !== '') {
            return (string)$_SESSION['t3bioStyle'][$style];
        }

        return (string)($settings[$style] ?? '');
    }
}
