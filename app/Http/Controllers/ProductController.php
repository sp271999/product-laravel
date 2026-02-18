<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Enums\Status;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Enum;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;



class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::query();

        if ($request->filled('search')) {
            $products->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $products->where('status', $request->status);
        }

        return view('product.index', [
            'products' => $products->get()
        ]);
    }

    public function create()
    {
        return view('product.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'status' => ['required', new Enum(Status::class)],
            'image' => 'nullable|image',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        Product::create([
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'status' => $request->status, // ✅ correct
            'image' => $imagePath,
        ]);

        return redirect()
            ->route('product.index')
            ->with('success', 'Product created successfully.');
    }

    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        return view('product.edit', compact('product'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'status' => ['required', new Enum(Status::class)],
            'image' => 'nullable|image',
        ]);

        $product = Product::findOrFail($id);
        $imagePath = $product->image;

        if ($request->hasFile('image')) {
            if ($product->image && \Storage::disk('public')->exists($product->image)) {
                \Storage::disk('public')->delete($product->image);
            }
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $product->update([
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'status' => $request->status,
            'image' => $imagePath,
        ]);

        return redirect()
            ->route('product.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(string $id)
    {
        Product::findOrFail($id)->delete();

        return redirect()
            ->route('product.index')
            ->with('success', 'Product deleted successfully.');
    }

//    // SHOP PRODUCTS (GRID)
// public function viewProducts()
// {
//     $products = Product::where('status', Status::COMPLETED)->get();
//     return view('product.view', compact('products'));
// }

// // CART ITEMS
// public function cart()
// {
//     $cartItems = Cart::with('product')
//         ->where('user_id', Auth::id())
//         ->get();

//     return view('product.cart', compact('cartItems'));
// }

}
