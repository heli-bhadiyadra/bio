<?php

declare(strict_types=1);

namespace Nitsan\NsGoogleMap\Utility;

use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;
use NITSAN\NsLicense\Domain\Repository\NsLicenseRepository;

/**
 * LicenseUtility
 *
 * Utility class for checking license validity without making server calls
 */
final class LicenseUtility
{
    /**
     * @return array|null License data array or null if not found
     */
    private static function fetchLicenseData(): ?array
    {
        try {
            $nsLicenseRepo = GeneralUtility::makeInstance(NsLicenseRepository::class);
            $licenseDataArray = $nsLicenseRepo->fetchData('ns_google_map');

            if (empty($licenseDataArray) || !isset($licenseDataArray[0])) {
                return null;
            }

            return $licenseDataArray[0];
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * @param array $licenseItem License data array
     */
    private static function validateLicenseDomain(array $licenseItem): bool
    {
        if ($licenseItem['license_key']) {
            if ($licenseItem['order_id'] != '' && str_ends_with($licenseItem['order_id'], 'EXPIRED_')) {
                return false;
            }
        }
        $domainsList = GeneralUtility::trimExplode(',', implode(',', [
            $licenseItem['local_domains'] ?? '',
            $licenseItem['staging_domains'] ?? '',
            $licenseItem['domains'] ?? '',
        ]), true);
        $hostName = $_SERVER['HTTP_HOST'] ?? null;
        if (in_array($hostName, $domainsList)) {
            return true;
        }

        return !empty(array_filter(
            $domainsList,
            fn($domain)
                => (str_ends_with($domain, '*') && str_starts_with($hostName, rtrim($domain, '*')))
                || (str_starts_with($domain, '*') && str_ends_with($hostName, ltrim($domain, '*')))
        ));

        return false;
    }


    /**
     * @return bool
     */
    public static function checkLicenseForModules(): bool
    {
        $isExtensionLoaded = ExtensionManagementUtility::isLoaded('ns_license');
        if (!$isExtensionLoaded) {
            return false;
        }

        $licenseRecord = self::fetchLicenseData();
        if ($licenseRecord === null) {
            return false;
        }
        return self::validateLicenseDomain($licenseRecord);
    }

    /**
     * @return bool
     */
    public static function checkLicenseForViewHelper(): bool
    {
        $licenseItem = self::fetchLicenseData();
        if ($licenseItem === null) {
            return true;
        }

        return !self::validateLicenseDomain($licenseItem);
    }
}
