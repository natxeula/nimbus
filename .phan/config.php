<?php

$cfg = require __DIR__ . '/../vendor/mediawiki/mediawiki-phan-config/src/config.php';

$cfg['directory_list'] = array_merge(
	$cfg['directory_list'],
	[
		// We don't actually *depend on* these extensions, we merely *support* them, but phan cannot tell the difference.
		'../../extensions/RandomGameUnit',
		'../../extensions/SocialProfile',
		'../../extensions/Video',
	]
);

$cfg['exclude_analysis_directory_list'] = array_merge(
	$cfg['exclude_analysis_directory_list'],
	[
		'vendor', // dear gods just no
		'../../extensions/RandomGameUnit',
		'../../extensions/SocialProfile',
		'../../extensions/Video',
	]
);

return $cfg;
