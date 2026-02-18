<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Product;
use App\Models\Cart;
use App\Models\Favorite;
use Illuminate\Support\Facades\Auth;



class CartController extends Controller
{
  public function store(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);

        $cart = Cart::where('user_id', Auth::id())
            ->where('product_id', $productId)
            ->first();

        if ($cart) {
            $cart->increment('quantity');
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $productId,
                'product_price' => $product->price ?? 0, // adjust if price exists
                'quantity' => 1,
            ]);
        }

        return redirect('cart')->with('success', 'Product added to cart');
    }

     // 🛒 Show Cart
    public function index()
    {
        $cartItems = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        return view('cart.index', compact('cartItems'));
   
}

// ❌ Remove item from cart
public function destroy($id)
{
    $cart = Cart::where('id', $id)
        ->where('user_id', Auth::id())
        ->firstOrFail();

    $cart->delete();

    return redirect()->back()->with('success', 'Item removed from cart');
}



public function increase($id)
{
    $cart = Cart::findOrFail($id);
    $cart->increment('quantity');

    return response()->json([
        'quantity' => $cart->quantity,
        'total' => $cart->quantity * $cart->product_price,
    ]);
}

public function decrease($id)
{
    $cart = Cart::findOrFail($id);

    if ($cart->quantity > 1) {
        $cart->decrement('quantity');
    }

    return response()->json([
        'quantity' => $cart->quantity,
        'total' => $cart->quantity * $cart->product_price,
    ]);


}

  public function cartList()
{
    $products = Product::all();

    $favoriteIds = Favorite::where('user_id', Auth::id())
        ->pluck('product_id')
        ->toArray();

    return view('cart.cartlist', compact('products', 'favoriteIds'));
}


       // Show my cart
    public function mycart()
    {
        $carts = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        return view('cart.mycart', compact('carts'));
    }

    // Add to cart
    public function cartadd(Product $product)
    {
        Cart::create([
            'user_id'       => Auth::id(),
            'product_id'    => $product->id,
            'product_price' => $product->price,
            'quantity'      => 1,
        ]);

        return redirect()->route('cart.index')->with('success', 'Product added to cart');
    }


}
 



