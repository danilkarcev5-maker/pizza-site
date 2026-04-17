<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function create()
    {
        $cartItems = Auth::user()->cart()->with('product')->get();
        return view('orders.create', compact('cartItems'));
    }

    public function store(Request $request)
    {
        $cartItems = Auth::user()->cart()->with('product')->get();
        if ($cartItems->isEmpty()) {
            return redirect('/cart')->with('error', 'Корзина пуста');
        }

        $total = $cartItems->sum(function ($item) {
            return $item->quantity * $item->product->price;
        });

        $order = Order::create([
            'user_id' => Auth::id(),
            'total' => $total,
            'status' => 'pending',
        ]);

        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->product->price,
            ]);
        }

        Auth::user()->cart()->delete(); // Очистка корзины
        return redirect('/profile')->with('success', 'Заказ оформлен');
    }
}