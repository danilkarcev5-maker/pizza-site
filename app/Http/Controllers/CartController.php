<?php
namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $cartItems = Auth::user()->cart()->with('product')->get();
        return view('cart.index', compact('cartItems'));
    }

    public function update(Request $request, Cart $cart)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);
        $cart->update($request->only('quantity'));
        return back()->with('success', 'Количество обновлено');
    }

    public function destroy(Cart $cart)
    {
        $cart->delete();
        return back()->with('success', 'Товар удален из корзины');
    }
}