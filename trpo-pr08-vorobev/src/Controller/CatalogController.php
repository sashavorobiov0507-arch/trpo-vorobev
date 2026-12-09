<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\View;
use App\Repository\ProductRepository;

final class CatalogController
{
    public function __construct(
        private View $view,
        private ProductRepository $products,
    ) {
    }

    public function index(): void
    {
        $categoryValue = $_GET['category'] ?? '';
        $categoryId = filter_var($categoryValue, FILTER_VALIDATE_INT);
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
        ]);
    }

    public function show(): void
    {
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        $product = $id === false || $id === null ? null : $this->products->findById($id);

        if ($product === null) {
            http_response_code(404);
            $this->view->render('errors/not-found', ['title' => 'Товар не найден']);
            return;
        }

        $this->view->render('catalog/show', [
            'title' => $product->name,
            'product' => $product,
        ]);
    }
}
