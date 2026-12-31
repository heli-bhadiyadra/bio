<?php

if (getenv('IS_DDEV_PROJECT') == 'true') {
    $GLOBALS['TYPO3_CONF_VARS'] = array_replace_recursive(
        $GLOBALS['TYPO3_CONF_VARS'],
        [
            'DB' => [
                'Connections' => [
                    'Default' => [
                        'dbname' => 'db',
                        'driver' => 'mysqli',
                        'host' => 'db',
                        'password' => 'db',
                        'port' => 3306,
                        'user' => 'db',
                    ],
                ],
            ],
            'GFX' => [
                'processor' => 'ImageMagick',
                'processor_path' => '/usr/bin/',
                'processor_path_lzw' => '/usr/bin/',
            ],
            'MAIL' => [
                'defaultMailFromAddress' => 'noreply@bio14.ddev.site',
                'defaultMailFromName' => 'T3P BIO',
                'transport' => 'smtp',
                'transport_smtp_encrypt' => false,
                'transport_smtp_server' => 'localhost:1025',
            ],
            'SYS' => [
                'trustedHostsPattern' => '.*.*',
                'devIPmask' => '*',
                'displayErrors' => 1,
            ],
        ]
    );
} else {
    // Betaspace
    // Keep public merged CSS/JS under typo3temp/assets world-readable (avoids Apache 403).
    // Does not touch typo3temp/var (private caches/logs).
    umask(0022);
    $publicAssetPath = dirname(__DIR__, 2) . '/typo3temp/assets';
    if (is_dir($publicAssetPath)) {
        @chmod($publicAssetPath, 0755);
        foreach (['css', 'js', 'compressed', 'images', '_processed_'] as $sub) {
            $dir = $publicAssetPath . '/' . $sub;
            if (is_dir($dir)) {
                @chmod($dir, 0755);
            }
        }
    }

    $GLOBALS['TYPO3_CONF_VARS'] = array_replace_recursive(
        $GLOBALS['TYPO3_CONF_VARS'],
        [
            'DB' => [
                'Connections' => [
                    'Default' => [
                        'charset' => 'utf8mb4',
                        'dbname' => 'd0482b3c',
                        'driver' => 'mysqli',
                        'host' => 'localhost',
                        'password' => 'q5NJ5siAnXB4xGtggFPh',
                        'port' => 3306,
                        'user' => 'd0482b3c',
                    ],
                ],
            ],
            // Form finishers fail with "technical issue" if mail From/transport is invalid.
            'MAIL' => [
                'defaultMailFromAddress' => 'contact@t3planet.com',
                'defaultMailFromName' => 'T3P BIO',
                'transport' => 'sendmail',
                'transport_sendmail_command' => '/usr/sbin/sendmail -bs',
            ],
            'SYS' => [
                'trustedHostsPattern' => '.*',
            ],
        ]
    );
}
