<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Review;
use App\Models\UserAddress;
use Inertia\Inertia;

class OrderController extends Controller
{
    public function index()
    {
        $products = Product::where('is_visible', true)->with(['brand', 'category'])->get();

        $orders = Order::where('user_id', auth()->user()->id)->latest()->get()->map(function ($order) {
            return [
                'id' => $order->id,
                'user_id' => $order->user_id,
                'session_id' => $order->session_id,
                'status' => $order->status,
                'payment_method' => $order->payment_method,
                'total_price' => $order->total_price + $order->shipping_price,
                'created_at' => $order->created_at->format('M d, Y')
            ];
        });

        $orderItems = OrderItem::with(['order', 'product'])->get();

        $reviews = Review::all();

        return Inertia::render('Orders', compact('products', 'orders', 'orderItems', 'reviews'));
    }

    public function orderDetails(Order $order)
    {
        $user = UserAddress::where('customer_id', auth()->user()->id)->with('customer')->first();

        $orderDate = Order::where(['user_id' => auth()->user()->id, 'id' => $order->id])->get()->map(function ($order) {
            return [
                'created_at' => $order->created_at->format('d/m/Y')
            ];
        });

        $orderItems = OrderItem::where('order_id', $order->id)->with(['order', 'product'])->get();

        $payment = Payment::where('order_id', $order->id)->first();

        return Inertia::render('OrderDetails', compact('order', 'orderDate', 'orderItems', 'user', 'payment'));
    }

    public function writeReview()
    {
        request()->validate([
            'customer_id' => 'required|integer|exists:users,id',
            'product_id' => 'required|integer|exists:products,id',
            'rating' => 'required',
            'title' => 'required|string',
            'body' => 'required|string',
        ]);

        Review::create([
            'customer_id' => request()->customer_id,
            'product_id' => request()->product_id,
            'rate_number' => request()->rating,
            'title' => request()->title,
            'body' => request()->body,
        ]);
    }

    public function updateReview()
    {
        request()->validate([
            'customer_id' => 'required|integer|exists:users,id',
            'product_id' => 'required|integer|exists:products,id',
            'rating' => 'required',
            'title' => 'required|string',
            'body' => 'required|string',
        ]);

        Review::where(['customer_id' => auth()->user()->id, 'product_id' => request()->product_id])
            ->update([
                'customer_id' => request()->customer_id,
                'product_id' => request()->product_id,
                'rate_number' => request()->rating,
                'title' => request()->title,
                'body' => request()->body,
            ]);
    }
}
