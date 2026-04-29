<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OrdersController extends Controller

{
public function __construct()
{
    $this->middleware(function ($request, $next) {
        if (Auth::check() && Auth::user()->ban == 1) {
            Auth::logout();
            return redirect()->route('banned');
        }
        return $next($request);
    });
}
    public function orders()
    {
        $orders = DB::table('orders')
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        foreach($orders as $order){
            
            $user = DB::table('users')
                ->where('id', $order->user_id)
                ->first();
            $order->user_name = $user ? $user->name : 'Неизвестный';
            

            $order->products = DB::table('order_cart')
                ->select(
                    'products.name as product_name',
                    'order_cart.quantity',
                    'order_cart.unit_price',
                    DB::raw('order_cart.quantity * order_cart.unit_price as item_total')
                )
                ->join('products', 'products.id', '=', 'order_cart.products_id')
                ->where('order_cart.order_id', $order->id)
                ->get();
        }
        
        return view('orders', compact('orders'));
    }

public function removeOrders(Request $request)
{
 $orderId = $request->input('order_id');
    $userId = Auth()->user()->id;
    

    $order = DB::table('orders')
        ->where('id', $orderId)
        ->where('user_id', $userId)
        ->first();
    
    if ($order && in_array($order->status, ['processing', 'confirmed','active',])) {

        DB::table('orders')
            ->where('id', $orderId)
            ->where('user_id', $userId) 
            ->update(['status' => 'cancelled']);
        
        return redirect()->back()->with('success', 'Заказ успешно отменён');
    }
    
    return redirect()->back()->with('error', 'Заказ нельзя отменить');
}
}