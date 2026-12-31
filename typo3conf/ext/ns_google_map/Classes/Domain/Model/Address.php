<?php

declare(strict_types=1);

namespace Nitsan\NsGoogleMap\Domain\Model;

use TYPO3\CMS\Extbase\Annotation\ORM\Cascade;
use TYPO3\CMS\Extbase\Domain\Model\FileReference;
use TYPO3\CMS\Extbase\DomainObject\AbstractEntity;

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
 * Address
 */
class Address extends AbstractEntity
{
    /**
     * title
     *
     * @var string
     */
    protected $title = '';

    /**
     * logoImage
     *
     * @var \TYPO3\CMS\Extbase\Domain\Model\FileReference
     * @TYPO3\CMS\Extbase\Annotation\ORM\Cascade("remove")
     */
    protected $logoImage = null;


    /**
     * websiteLink
     *
     * @var string
     */
    protected $websiteLink = '';

    /**
     * websiteTitle
     *
     * @var string
     */
    protected $websiteTitle = '';

    /**
     * contact
     *
     * @var string
     */
    protected $contact = '';

    /**
    * moreInfo
    *
    * @var string
    */
    protected $moreInfo = '';

    /**
     * address
     *
     * @var string
     */
    protected $address = '';

    /**
     * infocontent
     *
     * @var string
     */
    protected $infocontent = '';

    /**
     * maplink
     *
     * @var bool
     */
    protected $maplink = false;

    /**
     * closebyclick
     *
     * @var bool
     */
    protected $closebyclick = false;

    /**
     * openbyclick
     *
     * @var bool
     */
    protected $openbyclick = false;

    /**
     * opened
     *
     * @var bool
     */
    protected $opened = false;

    /**
     * latitude
     *
     * @var string
     */
    protected $latitude = '';

    /**
     * longitude
     *
     * @var string
     */
    protected $longitude = '';

    /**
     * map
     *
     * @var string
     */
    protected $map = '';

    /**
     * markerImage
     *
     * @var FileReference
     * @Cascade remove
     */
    protected $markerImage = null;

    /**
     * Returns the title
     *
     * @return string $title
     */
    public function getTitle(): string
    {
        return $this->title;
    }

    /**
     * Sets the title
     *
     * @param string $title
     * @return void
     */
    public function setTitle($title): void
    {
        $this->title = $title;
    }

    /**
     * Returns the logoImage
     *
     * @return \TYPO3\CMS\Extbase\Domain\Model\FileReference $logoImage
     */
    public function getLogoImage()
    {
        return $this->logoImage;
    }

    /**
     * Sets the logoImage
     *
     * @param \TYPO3\CMS\Extbase\Domain\Model\FileReference $logoImage
     * @return void
     */
    public function setLogoImage(\TYPO3\CMS\Extbase\Domain\Model\FileReference $logoImage): void
    {
        $this->logoImage = $logoImage;
    }

    /**
     * Returns the address
     *
     * @return string $address
     */
    public function getAddress(): string
    {
        return $this->address;
    }

    /**
     * Sets the address
     *
     * @param string $address
     * @return void
     */
    public function setAddress($address): void
    {
        $this->address = $address;
    }

    /**
     * Returns the infocontent
     *
     * @return string $infocontent
     */
    public function getInfocontent(): string
    {
        return $this->infocontent;
    }

    /**
     * Sets the infocontent
     *
     * @param string $infocontent
     * @return void
     */
    public function setInfocontent($infocontent): void
    {
        $this->infocontent = $infocontent;
    }

    /**
     * Returns the maplink
     *
     * @return bool $maplink
     */
    public function getMaplink(): bool
    {
        return $this->maplink;
    }

    /**
     * Sets the maplink
     *
     * @param bool $maplink
     * @return void
     */
    public function setMaplink($maplink): void
    {
        $this->maplink = $maplink;
    }

    /**
     * Returns the closebyclick
     *
     * @return bool $closebyclick
     */
    public function getClosebyclick(): bool
    {
        return $this->closebyclick;
    }

    /**
     * Sets the closebyclick
     *
     * @param bool $closebyclick
     * @return void
     */
    public function setClosebyclick($closebyclick): void
    {
        $this->closebyclick = $closebyclick;
    }

    /**
     * Returns the boolean state of closebyclick
     *
     * @return bool
     */
    public function isClosebyclick(): bool
    {
        return $this->closebyclick;
    }

    /**
     * Returns the openbyclick
     *
     * @return bool $openbyclick
     */
    public function getOpenbyclick(): bool
    {
        return $this->openbyclick;
    }

    /**
     * Sets the openbyclick
     *
     * @param bool $openbyclick
     * @return void
     */
    public function setOpenbyclick($openbyclick): void
    {
        $this->openbyclick = $openbyclick;
    }

    /**
     * Returns the boolean state of openbyclick
     *
     * @return bool
     */
    public function isOpenbyclick(): bool
    {
        return $this->openbyclick;
    }

    /**
     * Returns the opened
     *
     * @return bool $opened
     */
    public function getOpened(): bool
    {
        return $this->opened;
    }

    /**
     * Sets the opened
     *
     * @param bool $opened
     * @return void
     */
    public function setOpened($opened): void
    {
        $this->opened = $opened;
    }

    /**
     * Returns the latitude
     *
     * @return string $latitude
     */
    public function getLatitude(): string
    {
        return $this->latitude;
    }

    /**
     * Sets the latitude
     *
     * @param string $latitude
     * @return void
     */
    public function setLatitude($latitude): void
    {
        $this->latitude = $latitude;
    }

    /**
     * Returns the longitude
     *
     * @return string $longitude
     */
    public function getLongitude(): string
    {
        return $this->longitude;
    }

    /**
     * Sets the longitude
     *
     * @param string $longitude
     * @return void
     */
    public function setLongitude($longitude): void
    {
        $this->longitude = $longitude;
    }

    /**
     * Returns the map
     *
     * @return string $map
     */
    public function getMap(): string
    {
        // @extensionScannerIgnoreLine
        return $this->map;
    }

    /**
     * Sets the map
     *
     * @param string $map
     * @return void
     */
    public function setMap($map): void
    {
        // @extensionScannerIgnoreLine
        $this->map = $map;
    }

    /**
     * Returns the markerImage
     *
     * @return null|FileReference markerImage
     */
    public function getMarkerImage(): ?FileReference
    {
        return $this->markerImage;
    }

    /**
     * Sets the markerImage
     *
     * @param FileReference $markerImage
     * @return void
     */
    public function setMarkerImage(FileReference $markerImage): void
    {
        $this->markerImage = $markerImage;
    }

    /**
     * Returns the websiteLink
     *
     * @return string $websiteLink
     */
    public function getWebsiteLink()
    {
        return $this->websiteLink;
    }

    /**
     * Sets the websiteLink
     *
     * @param string $websiteLink
     * @return void
     */
    public function setWebsiteLink($websiteLink): void
    {
        $this->websiteLink = $websiteLink;
    }


    /**
     * Returns the websiteLink
     *
     * @return string $websiteTitle
     */
    public function getWebsiteTitle()
    {
        return $this->websiteTitle;
    }

    /**
     * Sets the websiteLink
     *
     * @param string $websiteTitle
     * @return void
     */
    public function setWebsiteTitle($websiteTitle): void
    {
        $this->websiteTitle = $websiteTitle;
    }

    /**
    * Returns the contact
    *
    * @return string $contact
    */
    public function getContact()
    {
        return $this->contact;
    }

    /**
     * Sets the contact
     *
     * @param string $contact
     * @return void
     */
    public function setContact($contact): void
    {
        $this->contact = $contact;
    }

    /**
     * Returns the moreInfo
     *
     * @return string $moreInfo
     */
    public function getMoreInfo()
    {
        return $this->moreInfo;
    }

    /**
     * Sets the moreInfo
     *
     * @param string $moreInfo
     * @return void
     */
    public function setMoreInfo($moreInfo): void
    {
        $this->moreInfo = $moreInfo;
    }
}
