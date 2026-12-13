<?php

namespace Webkul\PaymentId\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Config;
use Illuminate\View\View;
use Webkul\Checkout\Facades\Cart;
use Webkul\Sales\Contracts\Order;
use Webkul\Sales\Repositories\OrderRepository;

class PaymentRedirectController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(protected OrderRepository $orderRepository) {}

    /**
     * Payment method codes handled by the generic pending-payment flow.
     *
     * @var array
     */
    protected const CODES = ['xendit', 'doku', 'tripay', 'ipaymu', 'oy', 'flip'];

    /**
     * Create the order and show pending payment instructions.
     *
     * @param  string  $code
     * @return View|RedirectResponse
     */
    public function redirect($code)
    {
        if (! in_array($code, self::CODES)) {
            abort(404);
        }

        $cart = Cart::getCart();

        if (! $cart) {
            return redirect()->route('shop.checkout.cart.index');
        }

        $order = $this->createOrder();

        if (! $order) {
            session()->flash('error', 'Gagal membuat pesanan. Silakan coba lagi.');

            return redirect()->route('shop.checkout.cart.index');
        }

        Cart::deActivateCart();

        $method = Config::get("payment_methods.{$code}");

        return view('paymentid::pending-redirect', [
            'order' => $order,
            'methodCode' => $code,
            'methodTitle' => $method['title'] ?? $code,
            'description' => $method['description'] ?? '',
        ]);
    }

    /**
     * Create the order from the current cart.
     *
     * @return Order|null
     */
    protected function createOrder()
    {
        try {
            return $this->orderRepository->create(Cart::prepareDataForOrder());
        } catch (\Throwable $e) {
            report($e);

            return null;
        }
    }
}
