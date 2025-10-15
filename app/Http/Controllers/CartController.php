<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Display the shopping cart
     */
    public function index()
    {
        $cartItems = CartItem::where('user_id', Auth::id())
            ->with('product.category')
            ->get();
            
        $subtotal = $cartItems->sum('subtotal');
        $tax = $subtotal * 0.20; // 20% TVA (adjust as needed)
        $total = $subtotal + $tax;
        
        return view('cart.index', compact('cartItems', 'subtotal', 'tax', 'total'));
    }

    /**
     * Add product to cart
     */
    public function add(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:100',
        ]);

        // Check if product is active
        if (!$product->is_active) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Ce produit n\'est plus disponible.'], 400);
            }
            return back()->with('error', 'Ce produit n\'est plus disponible.');
        }

        // Check stock
        if ($product->stock < $request->quantity) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Stock insuffisant. Disponible: ' . $product->stock], 400);
            }
            return back()->with('error', 'Stock insuffisant. Disponible: ' . $product->stock);
        }

        // Check if item already in cart
        $cartItem = CartItem::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        if ($cartItem) {
            // Update quantity
            $newQuantity = $cartItem->quantity + $request->quantity;
            
            if ($newQuantity > $product->stock) {
                if ($request->expectsJson()) {
                    return response()->json(['error' => 'Stock insuffisant. Disponible: ' . $product->stock], 400);
                }
                return back()->with('error', 'Stock insuffisant. Disponible: ' . $product->stock);
            }
            
            $cartItem->update([
                'quantity' => $newQuantity,
            ]);
            
            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'message' => 'Quantité mise à jour dans le panier!']);
            }
            return back()->with('success', 'Quantité mise à jour dans le panier!');
        }

        // Add new item to cart
        CartItem::create([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
            'quantity' => $request->quantity,
            'price' => $product->price,
        ]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Produit ajouté au panier!']);
        }
        return back()->with('success', 'Produit ajouté au panier!');
    }

    /**
     * Update cart item quantity
     */
    public function update(Request $request, CartItem $cartItem)
    {
        // Ensure user owns this cart item
        if ($cartItem->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'quantity' => 'required|integer|min:1|max:100',
        ]);

        // Check stock
        if ($cartItem->product->stock < $request->quantity) {
            return back()->with('error', 'Stock insuffisant. Disponible: ' . $cartItem->product->stock);
        }

        $cartItem->update([
            'quantity' => $request->quantity,
        ]);

        return back()->with('success', 'Quantité mise à jour!');
    }

    /**
     * Remove item from cart
     */
    public function remove(CartItem $cartItem)
    {
        // Ensure user owns this cart item
        if ($cartItem->user_id !== Auth::id()) {
            abort(403);
        }

        $cartItem->delete();

        return back()->with('success', 'Produit retiré du panier!');
    }

    /**
     * Clear entire cart
     */
    public function clear()
    {
        CartItem::where('user_id', Auth::id())->delete();

        return back()->with('success', 'Panier vidé!');
    }

    /**
     * Get cart count for header badge
     */
    public function count()
    {
        $count = CartItem::where('user_id', Auth::id())->sum('quantity');
        
        return response()->json(['count' => $count]);
    }
}
