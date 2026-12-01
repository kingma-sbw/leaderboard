<?php declare(strict_types=1);
define( 'ROOT', __DIR__. '/' );

// production: settings.php (defines const SETTINGS) outside the document root, e.g. leaderboard.sbw.media/config
// development: config/settings.ini inside the project
if( is_file( ROOT . '../config/settings.php' ) ) {
	require_once ROOT . '../config/settings.php';
} elseif( is_file( ROOT . 'config/settings.php' ) ) {
	require_once ROOT . 'config/settings.php';
} else {
	define( 'SETTINGS', parse_ini_file( ROOT . 'config/settings.ini', true ) );
}

require ROOT . 'vendor/autoload.php';
require ROOT . 'inc/logger.inc.php';
