<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Product;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;

class CheckOutController extends Controller
{
     public function checkoutindex()
    {
        $userId = Auth::id();

        $cartItems = Cart::with('product')
            ->where('user_id', $userId)
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }

        $grandTotal = 0;
        foreach ($cartItems as $item) {
            $grandTotal += $item->product_price * $item->quantity;
        }

        return view('cart.checkout', compact('cartItems', 'grandTotal'));
    }

    /**
     * Confirm order (SINGLE TABLE LOGIC)
     */
    public function confirm()
    {
        $userId = Auth::id();

        $cartItems = Cart::where('user_id', $userId)->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Cart already empty.');
        }

        // ✔ Order confirmed (logic-only, no DB insert)
        // ✔ You already used cart data for checkout

        // ✅ Clear cart AFTER confirmation
        Cart::where('user_id', $userId)->delete();

        return redirect()->route('cart.index')
            ->with('success', 'Order placed successfully 🎉');
    }
}
