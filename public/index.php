<?php

declare(strict_types=1);

/**
 * Graceland Tourism - Front Controller
 */

require dirname(__DIR__) . '/config/bootstrap.php';

// Multi-class controller files
require_once BASE_PATH . '/app/Controllers/PageControllers.php';
require_once BASE_PATH . '/app/Controllers/Api/ApiControllers.php';

$app = \Core\App::getInstance();
$router = $app->router();

require BASE_PATH . '/routes/web.php';

$app->run();
