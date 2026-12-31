<?php

declare(strict_types=1);

namespace Nitsan\NsGoogleMap\EventListener;

use NITSAN\NsLicense\Service\LicenseService;
use TYPO3\CMS\Core\Authentication\BackendUserAuthentication;
use TYPO3\CMS\Core\Package\PackageManager;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Core\Authentication\Event\AfterUserLoggedInEvent;

// @extensionScannerIgnoreLine
final class BackendUserLogin
{
    public function __invoke(AfterUserLoggedInEvent $event): void
    {
        if ($event->getUser() instanceof BackendUserAuthentication) {
            // Let's check license system
            $isLicenseActivate = GeneralUtility::makeInstance(PackageManager::class)->isPackageActive('ns_license');

            if ($isLicenseActivate) {
                $nsLicenseModule = GeneralUtility::makeInstance(LicenseService::class);
                $nsLicenseModule->connectToServer('ns_google_map', 0);
            }
        }
    }
}
