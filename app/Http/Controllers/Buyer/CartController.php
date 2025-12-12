<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    protected $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function index()
    {
        $cart = $this->cartService->getCart();
        return view('buyer.cart.index', compact('cart'));
    }

    public function add(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'nullable|integer|min:1',
            'attributes' => 'nullable|array'
        ]);

        try {
            $this->cartService->addItem(
                $product, 
                $request->quantity ?? 1,
                $request->attributes
            );

            return response()->json([
                'success' => true,
                'message' => 'Product added to cart successfully!',
                'cart_total_items' => $this->cartService->getTotalItems()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error adding product to cart: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'required|integer|min:0'
        ]);

        try {
            $cart = $this->cartService->getCart();
            $currentItem = $cart->items->firstWhere('product_id', $product->id);
            $oldQuantity = $currentItem ? $currentItem->quantity : 0;
            $oldSubtotal = $currentItem ? $currentItem->subtotal : 0;

            if ($request->quantity == 0) {
                $this->cartService->removeItem($product->id);
                $message = 'Product removed from cart.';
            } else {
                $this->cartService->updateItem($product->id, $request->quantity);
                $message = 'Cart updated successfully!';
            }

            $cart = $this->cartService->getCart();
            $newItem = $cart->items->firstWhere('product_id', $product->id);
            $newSubtotal = $newItem ? $newItem->subtotal : 0;

            // Calculate percentage change
            $percentageChange = 0;
            if ($oldSubtotal > 0 && $newSubtotal > 0) {
                $percentageChange = (($newSubtotal - $oldSubtotal) / $oldSubtotal) * 100;
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'cart' => [
                    'total' => $cart->total,
                    'total_items' => $cart->total_items
                ],
                'item_subtotal' => $newSubtotal,
                'percentage_change' => round($percentageChange, 2),
                'old_quantity' => $oldQuantity,
                'new_quantity' => $request->quantity
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating cart: ' . $e->getMessage()
            ], 500);
        }
    }

    public function remove(Product $product)
    {
        try {
            $cart = $this->cartService->getCart();
            $currentItem = $cart->items->firstWhere('product_id', $product->id);
            $oldSubtotal = $currentItem ? $currentItem->subtotal : 0;

            $this->cartService->removeItem($product->id);

            $cart = $this->cartService->getCart();

            return response()->json([
                'success' => true,
                'message' => 'Product removed from cart.',
                'cart' => [
                    'total' => $cart->total,
                    'total_items' => $cart->total_items
                ],
                'removed_subtotal' => $oldSubtotal
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error removing product from cart: ' . $e->getMessage()
            ], 500);
        }
    }

    public function clear()
    {
        try {
            $this->cartService->clear();

            return response()->json([
                'success' => true,
                'message' => 'Cart cleared successfully!',
                'cart' => [
                    'total' => 0,
                    'total_items' => 0
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error clearing cart: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getCartSummary()
    {
        $cart = $this->cartService->getCart();
        
        return response()->json([
            'total_items' => $cart->total_items,
            'total' => $cart->total
        ]);
    }
}