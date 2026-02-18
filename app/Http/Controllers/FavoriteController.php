<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Product;
use App\Models\Cart;
use App\Models\Favorite;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
     public function store(Product $product)
    {
        Favorite::firstOrCreate([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
        ]);

        return back()->with('success', 'Added to favorites ❤️');
    }

     public function toggle(Product $product)
    {
        $favorite = Favorite::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        if ($favorite) {
            // remove favorite
            $favorite->delete();
            return response()->json(['status' => 'removed']);
        } else {
            // add favorite
            Favorite::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
            ]);
            return response()->json(['status' => 'added']);
        }
    }
}
