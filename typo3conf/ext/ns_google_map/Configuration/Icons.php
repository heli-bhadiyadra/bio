<?php

declare(strict_types=1);

use TYPO3\CMS\Core\Imaging\IconProvider\SvgIconProvider;

return [
    'ext-google-map-icon' => [
        'provider' => SvgIconProvider::class,
        'source' => 'EXT:ns_google_map/Resources/Public/Icons/ns_google_map.svg',
    ],
];
