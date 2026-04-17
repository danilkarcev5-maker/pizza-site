<?php
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->get();
        return view('products.index', compact('products'));
    }

    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    public function addToCart(Request $request, Product $product)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);

        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Войдите, чтобы добавить в корзину');
        }

        Auth::user()->cart()->updateOrCreate(
            ['product_id' => $product->id],
            ['quantity' => $request->quantity]
        );

        return redirect('/cart')->with('success', 'Товар добавлен в корзину');
    }
}