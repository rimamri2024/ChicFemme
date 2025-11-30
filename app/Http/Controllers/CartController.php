<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    /**
     * Quick buy - Create order directly from product
     */
    public function quickBuy(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
            'shipping_address' => 'required|string|max:500',
        ]);

        try {
            DB::beginTransaction();

            // Check stock
            if ($product->stock < $request->quantity) {
                return back()->with('error', 'Stock insuffisant pour ce produit.');
            }

            // Calculate total
            $totalPrice = $product->price * $request->quantity;

            // Create order
            $order = Order::create([
                'user_id' => Auth::id(),
                'status' => 'pending',
                'total_price' => $totalPrice,
                'shipping_address' => $request->shipping_address,
            ]);

            // Create order item
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => $request->quantity,
                'price' => $product->price,
            ]);

            // Update stock
            $product->decrement('stock', $request->quantity);

            DB::commit();

            return redirect()->route('shop.index')->with('success', 'Commande confirmée avec succès ! Votre commande #' . $order->id . ' a été enregistrée.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Une erreur est survenue lors de la création de la commande.');
        }
    }

    /**
     * View cart (session-based)
     */
    public function viewCart()
    {
        $cart = session()->get('cart', []);
        return view('cart.index', compact('cart'));
    }

    /**
     * Add product to cart
     */
    public function addToCart(Request $request, Product $product)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $request->quantity ?? 1;
        } else {
            $cart[$product->id] = [
                'name' => $product->name,
                'price' => $product->price,
                'image' => $product->image,
                'quantity' => $request->quantity ?? 1,
            ];
        }

        session()->put('cart', $cart);
        return back()->with('success', 'Produit ajouté au panier !');
    }

    /**
     * Remove product from cart
     */
    public function removeFromCart(Product $product)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            unset($cart[$product->id]);
            session()->put('cart', $cart);
        }

        return back()->with('success', 'Produit retiré du panier.');
    }

    /**
     * Checkout - Create order from cart
     */
    public function checkout(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string|max:500',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return back()->with('error', 'Votre panier est vide.');
        }

        try {
            DB::beginTransaction();

            $totalPrice = 0;

            // Calculate total
            foreach ($cart as $id => $details) {
                $totalPrice += $details['price'] * $details['quantity'];
            }

            // Create order
            $order = Order::create([
                'user_id' => Auth::id(),
                'status' => 'pending',
                'total_price' => $totalPrice,
                'shipping_address' => $request->shipping_address,
            ]);

            // Create order items
            foreach ($cart as $id => $details) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $id,
                    'quantity' => $details['quantity'],
                    'price' => $details['price'],
                ]);

                // Update stock
                $product = Product::find($id);
                if ($product) {
                    $product->decrement('stock', $details['quantity']);
                }
            }

            // Clear cart
            session()->forget('cart');

            DB::commit();

            return redirect()->route('shop.index')->with('success', 'Commande confirmée avec succès ! Votre commande #' . $order->id . ' a été enregistrée.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Une erreur est survenue lors de la création de la commande.');
        }
    }
}
