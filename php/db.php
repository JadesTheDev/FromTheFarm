<?php
// Compatibility include for existing scripts. Connection settings now live in the model.
require_once __DIR__ . '/app/bootstrap.php';
$pdo = FromTheFarm\Models\Database::connect();
