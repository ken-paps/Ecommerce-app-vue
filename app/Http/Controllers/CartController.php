<?php

namespace App\Http\Controllers;

use App\Helper\Cart;
use App\Http\Resources\CartResource;
use App\Models\CartItem;
use App\Models\Country;
use App\Models\Product;
use Inertia\Inertia;

class CartController extends Controller
{
    public function index()
    {
        $products = Product::where('is_visible', true)->with(['brand', 'category'])->get();

        if (auth()->user()) {
            $cartItems = CartItem::where('user_id', auth()->user()->id)->get();

            if ($cartItems->count() >= 0) {
                return Inertia::render('Cart', ['cart_items' => $cartItems, 'products' => $products]);
            }
        } else {
            $cartItems = Cart::getCookieCartItems();

            if (count($cartItems) >= 0) {
                $cartItems = new CartResource(Cart::getProductsAndCartItems());
                return Inertia::render('Cart', ['cart_items' => $cartItems, 'products' => $products]);
            } else {
                return redirect()->back();
            }
        }
    }

    public function store()
    {
        $product = request()->product;
        $quantity = request()->post('quantity', request()->integer('quantity'));

        if (auth()->user()) {
            $cartItem = CartItem::where(['user_id' => auth()->user()->id, 'product_id' => $product['id']])->first();

            if ($cartItem) {
                $cartItem->increment('quantity');
            } else {
                CartItem::create([
                    'user_id' => auth()->user()->id,
                    'product_id' => $product['id'],
                    'quantity' => request()->integer('quantity')
                ]);
            }
        } else {
            $cartItems = Cart::getCookieCartItems();
            $productFound = false;

            foreach ($cartItems as &$item) {
                if ($item['product_id'] === $product['id']) {
                    $item['quantity'] += $quantity;
                    $productFound = true;
                    break;
                }
            }

            if (!$productFound) {
                $cartItems[] = [
                    'user_id' => null,
                    'product_id' => $product['id'],
                    'quantity' => $quantity,
                    'price' => $product['price']
                ];
            }

            Cart::setCookieCartItems($cartItems);
        }

        return redirect()->back();
    }

    public function update()
    {
        $product = request()->product;

        $quantity = request()->integer('quantity');

        if (auth()->user()) {
            if ($quantity < 1) {
                return redirect()->back();
            } else {
                CartItem::where([
                    'user_id' => auth()->user()->id,
                    'product_id' => $product['id']
                ])->update(['quantity' => $quantity]);
            }
        } else {
            $cartItems = Cart::getCookieCartItems();

            foreach ($cartItems as &$item) {
                if ($quantity < 1) {
                    return redirect()->back();
                } else {
                    if ($item['product_id'] === $product['id']) {
                        $item['quantity'] = $quantity;
                        break;
                    }
                }
            }

            Cart::setCookieCartItems($cartItems);
        }

        return redirect()->back();
    }

    public function delete(Product $product)
    {
        if (auth()->user()) {
            CartItem::where([
                'user_id' => auth()->user()->id,
                'product_id' => $product->id
            ])->first()?->delete();

            if (CartItem::count() <= 0) {
                return redirect()->back()->with('info', 'Your cart is empty');
            } else {
                return redirect()->back();
            }
        } else {
            $cartItems = Cart::getCookieCartItems();

            foreach ($cartItems as $i => &$item) {
                if ($item['product_id'] === $product->id) {
                    array_splice($cartItems, $i, 1);
                    break;
                }
            }

            Cart::setCookieCartItems($cartItems);

            if (CartItem::count() <= 0) {
                return redirect()->back();
            } else {
                return redirect()->back();
            }
        }
    }

    public function confirm()
    {
        $products = Product::where('is_visible', true)->with(['brand', 'category'])->get();

        $countries = Country::all();

        $cartItems = Cart::getCookieCartItems();

        if (count($cartItems) >= 0) {
            $cartItems = new CartResource(Cart::getProductsAndCartItems());
            return Inertia::render('ConfirmOrder', compact('countries', 'cartItems', 'products'));
        } else {
            return redirect()->back();
        }
    }
}
