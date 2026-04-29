<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        
        $this->middleware(function ($request, $next) {
            if (Auth::check() && Auth::user()->ban == 1) {
                Auth::logout();
                return redirect()->route('banned');
            }
            return $next($request);
        });
    }

    public function cart()
    {
        $cart = DB::table("cart")
            ->join('products', 'products.id', '=', 'cart.product_id')
            ->where('cart.user_id', Auth::user()->id)  // ← ИСПРАВЛЕНО
            ->select(
                'cart.*',
                'products.id as product_id',
                'products.name',
                'products.model',
                'products.price',
                'products.image',
                'products.in_stock',
                'cart.count as cart_count'
            )
            ->get();
        
        return view('cart', ['cart' => $cart]);
    }

    public function add(Request $request)
    {
        $quantity = $request->input('quantity', 1);
        
        // Проверяем существование товара в корзине
        $exists = DB::table('cart')
            ->where('user_id', Auth::user()->id)
            ->where('product_id', $request->id)
            ->exists();
        
        if ($exists) {
            $cartItem = DB::table('cart')
                ->where('user_id', Auth::user()->id)
                ->where('product_id', $request->id)
                ->first();
            
            $newCount = $cartItem->count + $quantity;
            
            DB::table('cart')
                ->where('user_id', Auth::user()->id)
                ->where('product_id', $request->id)
                ->update(['count' => $newCount]);
            
            return redirect(route('cart'));
        }
        
        DB::table('cart')->insert([
            'user_id' => Auth::user()->id,
            'product_id' => $request->id,
            'status' => 'active',
            'count' => $quantity
        ]);
        
        return redirect(route('cart'));
    }

    public function remove(Request $request)
    {
        DB::table('cart')
            ->where('user_id', Auth::user()->id)
            ->where('product_id', $request->id)
            ->delete();
        return redirect()->back();
    }

    public function remove_add(Request $request)
    {
        DB::table('cart')
            ->where('user_id', Auth::user()->id)
            ->delete();
        return redirect()->back();
    }

    public function updateQuantity(Request $request)
    {
        $userId = Auth::user()->id;
        $productId = $request->id;
        $newCount = $request->count;
        
        if ($newCount < 1) {
            $newCount = 1;
        }
        
        $inStock = DB::table('products')
            ->where('id', $productId)
            ->value('in_stock');
        
        if ($newCount > $inStock) {
            $newCount = $inStock;
        }
        
        DB::table('cart')
            ->where('user_id', $userId)
            ->where('product_id', $productId)
            ->update(['count' => $newCount]);
        
        return redirect()->back();
    }

    public function add_order()
    {
        $userId = Auth::user()->id;
        
        $cart_items = DB::table('cart')
            ->join('products', 'products.id', '=', 'cart.product_id')
            ->where('cart.user_id', $userId)  // ← ИСПРАВЛЕНО
            ->where('cart.status', 'active')   // ← ИСПРАВЛЕНО
            ->select('cart.*', 'products.price')
            ->get();
        
        if ($cart_items->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Корзина пуста');
        }
        
        $totalAmount = 0;
        foreach ($cart_items as $item) {
            $totalAmount += $item->price * $item->count;
        }
        
        DB::table('orders')->insert([
            'user_id' => $userId,
            'status' => 'active',
            'total_amount' => $totalAmount,
            'created_at' => now()
        ]);
        
        $order = DB::table('orders')
            ->where('user_id', $userId)
            ->orderBy('id', 'desc')
            ->first();
        
        foreach ($cart_items as $cart_item) {
            DB::table('order_cart')->insert([
                'order_id' => $order->id,
                'products_id' => $cart_item->product_id,
                'quantity' => $cart_item->count,
                'unit_price' => $cart_item->price
            ]);
        }
        
        DB::table('cart')
            ->where('user_id', $userId)
            ->delete();
        
        return redirect()->route('orders')->with('success', 'Заказ #' . $order->id . ' успешно оформлен!');
    }
}