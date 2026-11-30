<?php
declare(strict_types=1);
// MVC page entry point serving the original React interface.
require __DIR__ . '/app/bootstrap.php';
(new FromTheFarm\Controllers\PageController())->home();
