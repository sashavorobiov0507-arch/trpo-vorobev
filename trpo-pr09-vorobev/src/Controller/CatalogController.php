<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\View;
use App\Repository\ProductRepository;
use App\Service\CartService;

final class CatalogController
{
    public function __construct(
        private View $view,
        private ProductRepository $products,
        private CartService $cart,
    ) {
    }

    public function index(): void
    {
        $categoryId = filter_var($_GET['category'] ?? '', FILTER_VALIDATE_INT);
        if ($categoryId === false || $categoryId === 0) {
            $categoryId = null;
        }

        $sort = (string) ($_GET['sort'] ?? 'name');
        $direction = (string) ($_GET['direction'] ?? 'asc');

        $products = $this->products->filterByCategory($categoryId);
        $products = $this->products->sort($products, $sort, $direction);

        $this->view->render('catalog/index', [
            'title' => 'Каталог',
            'products' => $products,
            'categories' => $this->products->categories(),
            'selectedCategory' => $categoryId,
            'sort' => in_array($sort, ['name', 'price'], true) ? $sort : 'name',
            'direction' => $direction === 'desc' ? 'desc' : 'asc',
            'cartCount' => $this->cart->count(),
        ]);
    }
}
