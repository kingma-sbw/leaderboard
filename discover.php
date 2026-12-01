<?php declare(strict_types=1);

require_once 'global.php';

use \Kingsoft\Persist\Db\Bootstrap;

// (re)generates the persist classes in classes/<namespace>/ from the database tables and views
$bootstrap = new Bootstrap( SETTINGS['api']['namespace'], ROOT . 'classes' );
$bootstrap->discover();
