<?php
declare(strict_types=1);
// MVC front controller; the public API contract is unchanged from Week 3.
require __DIR__ . '/app/bootstrap.php';
(new FromTheFarm\Controllers\ShopController())->handle();
