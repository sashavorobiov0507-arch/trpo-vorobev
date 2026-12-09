<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\View;
use App\Service\CartService;

final class CartController
{
    public function __construct(
        private View $view,
        private CartService $cart,
    ) {
    }

    public function index(): void
    {
        $flash = $_SESSION['cart_flash'] ?? null;
        unset($_SESSION['cart_flash']);

        $this->view->render('cart/index', [
            'title' => 'Корзина',
            'lines' => $this->cart->lines(),
            'total' => $this->cart->total(),
            'cartCount' => $this->cart->count(),
            'flash' => $flash,
        ]);
    }

    public function add(): void
    {
        $id = filter_var($_POST['product_id'] ?? null, FILTER_VALIDATE_INT);

        if ($id === false || $id === null || !$this->cart->add($id)) {
            $this->flash('Не удалось добавить товар');
        } else {
            $this->flash('Товар добавлен в корзину');
        }

        $this->redirect();
    }

    public function update(): void
    {
        $id = filter_var($_POST['product_id'] ?? null, FILTER_VALIDATE_INT);
        $quantity = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT);

        if ($id === false || $id === null || $quantity === false || $quantity === null
            || !$this->cart->setQuantity($id, $quantity)) {
            $this->flash('Количество должно быть положительным целым числом');
        } else {
            $this->flash('Количество изменено');
        }

        $this->redirect();
    }

    public function remove(): void
    {
        $id = filter_var($_POST['product_id'] ?? null, FILTER_VALIDATE_INT);

        if ($id === false || $id === null || !$this->cart->remove($id)) {
            $this->flash('Не удалось удалить товар');
        } else {
            $this->flash('Товар удалён');
        }

        $this->redirect();
    }

    private function flash(string $message): void
    {
        $_SESSION['cart_flash'] = $message;
    }

    private function redirect(): void
    {
        header('Location: /cart');
        exit;
    }
}
