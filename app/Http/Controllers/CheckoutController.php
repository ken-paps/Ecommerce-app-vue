<?php

namespace App\Http\Controllers;

use App\Helper\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\UserAddress;
use Inertia\Inertia;
use Stripe\Checkout\Session;
use Stripe\Stripe;
use Stripe\StripeClient;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class CheckoutController extends Controller
{
    public function store()
    {
        // request()->validate([
        //     'address' => 'required|string',
        //     'city' => 'required|string',
        //     'country' => 'required',
        //     'state' => 'required|string',
        //     'zipCode' => 'required|string',
        //     'phone' => 'required|string',
        // ]);

        $cart = request()->cart;
        $products = request()->products;

        $merged_data = [];

        foreach ($cart as $cart_item) {
            foreach ($products as $product) {
                if ($cart_item['product_id'] == $product['id']) {
                    $merged_data[] = array_merge($cart_item, [
                        'name' => $product['name'],
                        'price' => $product['price']
                    ]);
                }
            }
        }

        $stripe = new StripeClient(env('STRIPE_KEY'));

        dd($stripe);

        $line_items = [];

        foreach ($merged_data as $item) {
            $line_items[] = [
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => $item['name']
                    ],
                    'unit_amount' => (int)($item['price'] * 100)
                ],
                'quantity' => $item['quantity']
            ];
        }

        $checkout_session = $stripe->checkout->sessions->create([
            'line_items' => $line_items,
            'shipping_options' => [
                [
                    'shipping_rate_data' => [
                        'type' => 'fixed_amount',
                        'fixed_amount' => [
                            'amount' => request()->shipping * 100,
                            'currency' => 'usd'
                        ],
                        'display_name' => 'Courier Services',
                        'delivery_estimate' => [
                            'minimum' => ['unit' => 'business_day', 'value' => 2],
                            'maximum' => ['unit' => 'business_day', 'value' => 3],
                        ]
                    ]
                ]
            ],
            'mode' => 'payment',
            'success_url' => route('checkout.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('checkout.cancel'),
        ]);

        UserAddress::create([
            'customer_id' => auth()->user()->id,
            'address' => request()->address,
            'city' => request()->city,
            'country_id' => request()->country[1],
            'state' => request()->state,
            'zip_code' => request()->zipCode,
            'phone' => request()->phone,
        ]);

        $order = Order::create([
            'user_id' => auth()->user()->id,
            'status' => 'unpaid',
            'session_id' => $checkout_session->id,
            'payment_method' => 'stripe',
            'shipping_price' => request()->shipping,
            'total_price' => $checkout_session->amount_subtotal / 100,
        ]);

        $cart_items = CartItem::where('user_id', auth()->user()->id)->get();

        foreach ($cart_items as $single_item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $single_item->product_id,
                'quantity' => $single_item->quantity,
                'unit_price' => $single_item->product->price,
            ]);

            $single_item->delete();

            $cookie_cart_items = Cart::getCookieCartItems();

            foreach ($cookie_cart_items as $cookie_cart_item) {
                unset($cookie_cart_item);
            }

            array_splice($cookie_cart_items, 0, count($cookie_cart_items));
            Cart::setCookieCartItems($cookie_cart_items);
        }

        Payment::create([
            'order_id' => $order->id,
            'amount' => request()->total,
            'payment_status' => 'pending',
            'payment_type' => 'stripe',
            'created_by' => auth()->user()->id,
            'updated_by' => auth()->user()->id,
        ]);

        return Inertia::location($checkout_session->url);
    }

    public function success()
    {
        Stripe::setApiKey(env('STRIPE_KEY'));

        $session_id = request()->get('session_id');

        try {
            $session = Session::retrieve($session_id);

            if (!$session) {
                throw new NotFoundHttpException();
            } else {
                $order = Order::where('session_id', $session->id)->first();

                if (!$order) {
                    throw new NotFoundHttpException();
                } elseif ($order->status == 'unpaid') {
                    $order->status = 'paid';
                    $order->save();
                }

                return redirect('orders/' . $order->id);
            }
        } catch (\Exception $e) {
            throw new NotFoundHttpException();
        }
    }

    public function cancel() {}
}
