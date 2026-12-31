<?php

/***************************************************************
 * Extension Manager/Repository config file for ext "ns_news_comments".
 *
 * Auto generated 26-08-2026 13:28
 *
 * Manual updates:
 * Only the data in the array - everything else is removed by next
 * writing. "version" and "dependencies" must not be touched!
 ***************************************************************/

$EM_CONF[$_EXTKEY] = array (
  'title' => 'TYPO3 News Comments Extension',
  'description' => 'Add a full-featured comment system to your TYPO3 News articles. This extension provides easy comment management, a clean frontend interface, and SEO-friendly functionality to improve user engagement on your news pages.',
  'category' => 'plugin',
  'version' => '13.0.1',
  'state' => 'stable',
  'uploadfolder' => false,
  'clearcacheonload' => false,
  'author' => 'Team T3Planet',
  'author_email' => 'info@t3planet.de',
  'author_company' => 'T3Planet',
  'constraints' => 
  array (
    'depends' => 
    array (
      'typo3' => '11.0.0-13.9.99',
      'news' => '11.0.0-12.9.99',
    ),
    'conflicts' => 
    array (
    ),
    'suggests' => 
    array (
    ),
  ),
);

