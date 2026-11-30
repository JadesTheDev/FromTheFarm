<?php
declare(strict_types=1);
namespace FromTheFarm\Controllers;

use FromTheFarm\Views\ApplicationView;

final class PageController
{
    public function home(): void
    {
        ApplicationView::render(dirname(__DIR__, 2) . '/app.html');
    }
}
