<?php
declare(strict_types=1);
namespace FromTheFarm\Views;

final class JsonView
{
    public static function render(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        echo json_encode($data, JSON_THROW_ON_ERROR);
    }
}
