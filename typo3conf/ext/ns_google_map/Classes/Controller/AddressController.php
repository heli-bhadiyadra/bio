<?php

declare(strict_types=1);

namespace Nitsan\NsGoogleMap\Controller;

use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Core\Resource\FileRepository;
use TYPO3\CMS\Extbase\Mvc\Controller\ActionController;
use Nitsan\NsGoogleMap\Domain\Repository\AddressRepository;
use TYPO3\CMS\Extbase\Configuration\ConfigurationManagerInterface;
use TYPO3\CMS\Extbase\Domain\Model\FileReference as ExtbaseFileReference;

/***
 *
 * This file is part of the "Google Map" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 *
 *  (c) 2023
 *
 ***/

/**
 * AddressController
 */
class AddressController extends ActionController
{
    /**
     * addressRepository
     */
    protected $addressRepository;

    /**
     * contentObj
     */
    protected $contentObj = null;

    public function __construct(AddressRepository $addressRepository)
    {
        $this->addressRepository = $addressRepository;
    }
    /**
     * action list
     *
     * @return \Psr\Http\Message\ResponseInterface
     */
    public function listAction(): ResponseInterface
    {
        $configuration = $this->configurationManager->getConfiguration(ConfigurationManagerInterface::CONFIGURATION_TYPE_FRAMEWORK);
        $storageIds = '';
        $setting = $this->settings;
        $showResult = $setting['showresult'] ?? null;
        if ($showResult != 1) {
            $storageIds = $configuration['persistence']['storagePid'];
        }
        $data = ['storageIds' => $storageIds];

        if ($this->request->getAttribute('frontend.user')) {
            $this->request->getAttribute('frontend.user')->setAndSaveSessionData('tx_nsgooglemap_map', serialize($data));
            $storageIds = $this->request->getAttribute('frontend.user')->getSessionData('tx_nsgooglemap_map');
        }

        $this->contentObj = $this->request->getAttribute('currentContentObject');
        // @extensionScannerIgnoreLine
        $data = $this->contentObj->data;

        $sorting = $this->settings['sorting'] ?? null;
        $sortBy = $this->settings['sortby'] ?? null;
        $sortType = $this->settings['sorttype'] ?? null;

        if (empty($this->settings['address'])) {
            $address = $this->addressRepository->findAllAddresses($sorting, $sortBy, $sortType)->toArray();
        } else {
            $addressId = GeneralUtility::trimExplode(',', $this->settings['address']);
            $address = $this->addressRepository->findAddress($addressId, $sorting, $sortBy, $sortType)->toArray();
        }

        $maptypes = GeneralUtility::trimExplode(',', $this->settings['maptype']);
        $configurationManager = GeneralUtility::makeInstance(ConfigurationManagerInterface::class);
        $config = $configurationManager->getConfiguration(ConfigurationManagerInterface::CONFIGURATION_TYPE_FULL_TYPOSCRIPT);
        $constant = $config['plugin.']['tx_nsgooglemap_map.']['settings.'] ?? [];
        $pluginGdprEnabled = (string) ($this->settings['enableGdpr'] ?? '') === '1';
        $constantGdprEnabled = (string) ($constant['enableGdpr'] ?? '') === '1';
        $gdprEnabled = $pluginGdprEnabled || $constantGdprEnabled;

        $gdprSettings = [
            'enabled' => $gdprEnabled,
            'description' => $pluginGdprEnabled && !empty($this->settings['noticeDescription'])
                ? $this->settings['noticeDescription']
                : ($constant['description'] ?? ''),
            'noticeColor' => $pluginGdprEnabled && !empty($this->settings['noticeColor'])
                ? $this->settings['noticeColor']
                : ($constant['noticeColor'] ?? ''),
            'bgColor' => $pluginGdprEnabled && !empty($this->settings['bgColor'])
                ? $this->settings['bgColor']
                : ($constant['bgColor'] ?? ''),
            'buttonText' => $pluginGdprEnabled && !empty($this->settings['buttonText'])
                ? $this->settings['buttonText']
                : ($constant['buttonText'] ?? ''),
            'activeAllButtonText' => $pluginGdprEnabled && !empty($this->settings['activeAllButtonText'])
                ? $this->settings['activeAllButtonText']
                : ($constant['activeAllButtonText'] ?? ''),
            'buttonTextColor' => $pluginGdprEnabled && !empty($this->settings['buttonTextColor'])
                ? $this->settings['buttonTextColor']
                : ($constant['buttonTextColor'] ?? ''),
            'buttonColor' => $pluginGdprEnabled && !empty($this->settings['buttonColor'])
                ? $this->settings['buttonColor']
                : ($constant['buttonColor'] ?? ''),
            'bgImage' => $pluginGdprEnabled && !empty($this->settings['bgImage'])
                ? $this->settings['bgImage']
                : ($constant['bgImage'] ?? ''),
        ];

        if (($this->settings['wantBgImage'] ?? '') == '1' && $gdprEnabled) {
            $contentObj = $this->request->getAttribute('currentContentObject');
            $fileRepository = GeneralUtility::makeInstance(FileRepository::class);
            // @extensionScannerIgnoreLine
            $fileObjects = $fileRepository->findByRelation('tt_content', 'image', $contentObj->data['uid']);
            $fileObjects[0] ??= '';
            $this->view->assign('backImage', $fileObjects[0]);
        }
        $this->view->assignMultiple(
            [
                'constant' => $constant,
                'gdpr' => $gdprSettings,
                'locations' => $address,
                'maptypes' => $maptypes,
                'data' => $data,
                'storageData' => $storageIds,
            ]
        );
        return $this->htmlResponse();
    }

    /***
     * action find
     * These action created for the finds the record which are created
     * @return \Psr\Http\Message\ResponseInterface
     * */
    public function findAction(): ResponseInterface
    {
        $filter = [];
        $result = [];

        if ($this->request->hasArgument('searchoptions')) {
            $searchOptions = $this->request->getArgument('searchoptions');

            if (is_string($searchOptions)) {
                $filter['searchoptions'] = GeneralUtility::trimExplode(',', $searchOptions, true);
            } elseif (is_array($searchOptions)) {
                $filter['searchoptions'] = $searchOptions;
            }
        }

        if ($this->request->hasArgument('title')) {
            $filter['title'] = trim($this->request->getArgument('title'));
        }

        if ($this->request->hasArgument('address')) {
            $filter['address'] = $this->request->getArgument('address');
        }

        if (@unserialize($this->request->getArgument('storageData')) !== false) {
            $data = unserialize(
                $this->request->getArgument('storageData'),
                ['allowed_classes' => false]
            );
        } else {
            $data['storageIds'] = $this->request->getArgument('storageData');
        }

        $filter['storage'] = $data['storageIds'];
        if ($data['storageIds'] != '') {
            $filter['storage'] = GeneralUtility::trimExplode(',', $data['storageIds']);
        }

        // Find records with filters
        $records = $this->addressRepository->findRecord($filter);

        if (!empty($records)) {
            foreach ($records as $key => $value) {
                $result[$key][] = $value->getTitle();
                $result[$key][] = $value->getLatitude();
                $result[$key][] = $value->getLongitude();
                $result[$key][] = $value->getInfocontent();
                $result[$key][] = $value->getAddress();
                $result[$key][] = $this->getImageUrl($value->getMarkerImage());
                $result[$key][] = $this->getImageUrl($value->getLogoImage());
                $result[$key][] = $value->getContact();
                $result[$key][] = $value->getMoreInfo();
            }

            return $this->jsonResponse(json_encode($result));
        } else {
            return $this->jsonResponse(json_encode($records));
        }
    }

    /***
     * @return string|null
     * */
    public function getImageUrl(?ExtbaseFileReference $fileReference): ?string
    {
        if ($fileReference instanceof ExtbaseFileReference) {
            $falFile = $fileReference->getOriginalResource();
            return $falFile ? $falFile->getPublicUrl() : null;
        }

        return null;
    }
}
