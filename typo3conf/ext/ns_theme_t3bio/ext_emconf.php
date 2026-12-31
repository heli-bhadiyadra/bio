<?php
// Provide detailed information and dependencies of EXT:ns_theme_t3bio
$EM_CONF[$_EXTKEY] = [
	'title' => '[NITSAN] T3 Bio | Photofashion TYPO3 Template',
	'description' => 'T3 Bio TYPO3 Template is an ultimate tool to kickstart your project',
	'category' => 'templates',
	'author' => 'NITSAN Technologies Pvt Ltd',
	'author_email' => 'info@nitsan.in',
	'author_company' => 'NITSAN Technologies Pvt Ltd',
	'state' => 'stable',
	'version' => '13.0.0',
	'constraints' => [
		'depends' => [
			'typo3' => '12.0.0-13.9.99',
			'ns_basetheme' => '13.0.0-13.9.99',
			'container' => '3.0.0-3.9.99',
			'ke_search' => '5.0.0-6.9.99',
			'news' => '11.0.0-12.9.99',
			'ns_news_comments' => '13.0.0-13.9.99',
			'ns_sharethis' => '12.0.0-13.9.99',
			'ns_license' => '13.0.0-14.9.99',
		],
		'conflicts' => [
		],
		'suggests' => [
		],
	],
	'autoload' => [
		'psr-4' => [
			'NITSAN\\NsThemeT3Bio\\' => 'Classes/',
		],
	],
];
