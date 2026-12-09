<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\View;
use App\Service\CartService;
use App\Service\OrderService;
use App\Service\OrderValidator;
use App\Repository\DeliveryRepository;

final class CheckoutController
{
    public function __construct(
        private View $view,
        private CartService $cart,
        private DeliveryRepository $deliveries,
        private OrderValidator $validator,
        private OrderService $orders,
    ) {
    }

    public function form(): void
    {
        if ($this->cart->count() === 0) {
            $_SESSION['cart_flash'] = 'Сначала добавьте товары в корзину';
            header('Location: /cart');
            exit;
        }

        $this->renderForm([], [
            'name' => '',
            'email' => '',
            'address' => '',
            'delivery' => 'pickup',
        ]);
    }

    public function create(): void
    {
        $input = [
            'name' => trim((string) ($_POST['name'] ?? '')),
            'email' => trim((string) ($_POST['email'] ?? '')),
            'address' => trim((string) ($_POST['address'] ?? '')),
            'delivery' => trim((string) ($_POST['delivery'] ?? '')),
        ];

        $errors = $this->validator->validate($input);
        if ($this->cart->count() === 0) {
            $errors['cart'] = 'Корзина пуста';
        }

        if ($errors !== []) {
            $this->renderForm($errors, $input);
            return;
        }

        $order = $this->orders->create($input);
        header('Location: /checkout/success?id=' . $order->id);
        exit;
    }

    public function success(): void
    {
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        $order = $id === false || $id === null ? null : $this->orders->find($id);

        if ($order === null) {
            http_response_code(404);
            echo 'Заказ не найден';
            return;
        }

        $this->view->render('checkout/success', [
            'title' => 'Заказ оформлен',
            'order' => $order,
            'cartCount' => $this->cart->count(),
        ]);
    }

    private function renderForm(array $errors, array $old): void
    {
        $this->view->render('checkout/form', [
            'title' => 'Оформление заказа',
            'errors' => $errors,
            'old' => $old,
            'lines' => $this->cart->lines(),
            'total' => $this->cart->total(),
            'deliveries' => $this->deliveries->all(),
            'cartCount' => $this->cart->count(),
        ]);
    }
}
