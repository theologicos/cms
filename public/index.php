<?php

declare(strict_types=1);

define('BASE_DIR', dirname(__DIR__));

require BASE_DIR . '/app/bootstrap.php';

\App\Core\App::run();
