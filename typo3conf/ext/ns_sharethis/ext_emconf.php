<?php

/***************************************************************
 * Extension Manager/Repository config file for ext "ns_sharethis".
 ***************************************************************/

$EM_CONF[$_EXTKEY] = [
  'title' => 'Sharethis',
  'description' => 'With Help of TYPO3 ShareThis Extension, users can share the page/post with others effortlessly using the native share action.',
  'category' => 'plugin',
  'version' => '13.0.0',
  'state' => 'stable',
  'uploadfolder' => false,
  'clearcacheonload' => false,
  'author' => 'T3: Nilesh Malankiya, T3: Himanshu Ramavat, QA: Krishna Dhapa',
  'author_email' => 'sanjay@nitsan.in',
  'author_company' => 'T3Planet // NITSAN',
  'constraints' => [
    'depends' => [
      'typo3' => '12.0.0-13.9.99',
    ],
    'conflicts' => [],
    'suggests' => [],
  ],
  'autoload' => [
    'psr-4' => [
      'NITSAN\\NsSharethis\\' => 'Classes/',
    ],
  ],
];
