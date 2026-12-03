<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\View;

final class ErrorController
{
    public function __construct(private View $view)
    {
    }

    public function notFound(): void
    {
        http_response_code(404);
        $this->view->render('errors/404', ['title' => 'Страница не найдена']);
    }
}
