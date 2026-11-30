<?php
declare(strict_types=1);
namespace FromTheFarm\Views;

final class ApplicationView
{
    public static function render(string $entry): void
    {
        if (!is_file($entry)) {
            http_response_code(503);
            header('Content-Type: text/plain; charset=utf-8');
            echo 'Application build missing. See WEEK3-SETUP.md.';
            return;
        }
        header('Content-Type: text/html; charset=utf-8');
        // The existing React components are the interactive catalog and cart views.
        readfile($entry);
    }
}
