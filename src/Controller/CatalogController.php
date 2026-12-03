<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\View;
use App\Model\ProductRepository;

final class CatalogController
{
    public function __construct(
        private View $view,
        private ProductRepository $products,
    ) {
    }

    public function index(): void
    {
        $this->view->render('catalog/index', [
            'title' => 'Каталог',
            'products' => $this->products->all(),
        ]);
    }
}
