<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CartService
{
    protected $cart;

    public function __construct()
    {
        $this->cart = $this->getOrCreateCart();
    }

    public function getOrCreateCart()
    {
        try {
            if (Auth::check()) {
                return Cart::firstOrCreate([
                    'user_id' => Auth::id()
                ], [
                    'session_id' => null
                ]);
            } else {
                $sessionId = session()->get('cart_session_id');
                if (!$sessionId) {
                    $sessionId = Str::uuid();
                    session()->put('cart_session_id', $sessionId);
                }

                return Cart::firstOrCreate([
                    'session_id' => $sessionId,
                    'user_id' => null
                ]);
            }
        } catch (\Exception $e) {
            // Return a fallback cart object
            return new Cart();
        }
    }

    public function getCart()
    {
        try {
            if ($this->cart->exists) {
                return $this->cart->load(['items.product.images']);
            }
            
            // Return empty cart structure
            return (object) [
                'items' => collect(),
                'total' => 0,
                'total_items' => 0
            ];
        } catch (\Exception $e) {
            \Log::error('Error getting cart: ' . $e->getMessage());
            
            return (object) [
                'items' => collect(),
                'total' => 0,
                'total_items' => 0
            ];
        }
    }

    public function addItem(Product $product, $quantity = 1, $attributes = [])
    {
        DB::transaction(function () use ($product, $quantity, $attributes) {
            $existingItem = $this->cart->items()
                ->where('product_id', $product->id)
                ->first();

            $price = $product->sale_price ?: $product->regular_price;

            if ($existingItem) {
                $existingItem->update([
                    'quantity' => $existingItem->quantity + $quantity,
                    'attributes' => $attributes ?: $existingItem->attributes
                ]);
            } else {
                CartItem::create([
                    'cart_id' => $this->cart->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $price,
                    'attributes' => $attributes
                ]);
            }
        });

        return $this->getCart();
    }

    public function updateItem($productId, $quantity)
    {
        DB::transaction(function () use ($productId, $quantity) {
            $item = $this->cart->items()
                ->where('product_id', $productId)
                ->first();

            if ($item) {
                if ($quantity > 0) {
                    $item->update(['quantity' => $quantity]);
                } else {
                    $item->delete();
                }
            }
        });

        return $this->getCart();
    }

    public function removeItem($productId)
    {
        DB::transaction(function () use ($productId) {
            $this->cart->items()
                ->where('product_id', $productId)
                ->delete();
        });

        return $this->getCart();
    }

    public function clear()
    {
        DB::transaction(function () {
            $this->cart->items()->delete();
        });

        return $this->getCart();
    }

    public function getTotalItems()
    {
        return $this->cart->items->sum('quantity');
    }

    public function getTotal()
    {
        return $this->cart->total;
    }
}