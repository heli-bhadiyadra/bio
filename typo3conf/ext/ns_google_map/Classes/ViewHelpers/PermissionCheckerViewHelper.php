<?php

declare(strict_types=1);

namespace Nitsan\NsGoogleMap\ViewHelpers;

use Nitsan\NsGoogleMap\Utility\LicenseUtility;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

class PermissionCheckerViewHelper extends AbstractViewHelper
{
    public function render(): bool
    {
        if (!ExtensionManagementUtility::isLoaded('ns_license')) {
            return false;
        }
        return !LicenseUtility::checkLicenseForViewHelper();
    }
}
