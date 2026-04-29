<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class SellController extends Controller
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

 public function sell()
{
    // Проверяем, что пользователь - продавец (role = 1)
    if (Auth::user()->role != 1) {
        abort(403, 'Доступ запрещен. Только для продавцов.');
    }

    // Получаем только товары текущего продавца
    $products = DB::table('products')
        ->where('user_id', Auth::id())
        ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
        ->select('products.*', 'categories.name as category_name')
        ->orderBy('products.created_at', 'desc')
        ->get();

    $categories = DB::table('categories')->orderBy('name')->get();

    // Получаем уникальные заказы на товары продавца (упрощенный вариант без GROUP BY)
    $orderIds = DB::table('order_cart')
        ->join('products', 'products.id', '=', 'order_cart.products_id')
        ->where('products.user_id', Auth::id())
        ->select('order_cart.order_id')
        ->distinct()
        ->pluck('order_id');

    $orders = DB::table('orders')
        ->join('users', 'users.id', '=', 'orders.user_id')
        ->whereIn('orders.id', $orderIds)
        ->select(
            'orders.*',
            'users.name as user_name',
            'users.email as user_email',
            'users.phone as user_phone'
        )
        ->orderBy('orders.created_at', 'desc')
        ->get();

    // Для каждого заказа получаем сумму и товары
    foreach ($orders as $order) {
        // Получаем только товары продавца в этом заказе
        $sellerItems = DB::table('order_cart')
            ->join('products', 'products.id', '=', 'order_cart.products_id')
            ->where('order_cart.order_id', $order->id)
            ->where('products.user_id', Auth::id())
            ->select('order_cart.*', 'products.name', 'products.image', 'products.model', 'products.price')
            ->get();
        
        $order->items = $sellerItems;
        $order->total_items = $sellerItems->sum('quantity');
        $order->total_amount = $sellerItems->sum(function($item) {
            return $item->quantity * $item->unit_price;
        });
    }

    return view('sell', [
        'products' => $products,
        'categories' => $categories,
        'orders' => $orders
    ]);
}
 public function addProduct(Request $request)
{
    // Проверяем, что пользователь - продавец
    if (Auth::user()->role != 1) {
        return redirect()->back()->with('error', 'Доступ запрещен');
    }

    $request->validate([
        'name' => 'required|string|max:255',
        'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        'description' => 'required|string',
        'price' => 'required|numeric|min:0',
        'category_id' => 'required|integer|exists:categories,id',
        'year' => 'required|integer|min:2000|max:' . (date('Y') + 1),
        'country' => 'required|string|max:100',
        'model' => 'required|string|max:100',
        'in_stock' => 'required|integer|min:0'
    ]);

    // Обработка изображения
    $imagePath = '/public/img/default-product.jpg'; // значение по умолчанию
    
    if ($request->hasFile('image')) {
        $img = $request->file('image');
        $typeImg = $img->extension();
        $uniqName = Str::uuid();
        $nameImg = $uniqName . '.' . $typeImg;
        
        $folderPath = public_path('img');
        
        if (!File::exists($folderPath)) {
            File::makeDirectory($folderPath, 0755, true);
        }
        
        $img->move($folderPath, $nameImg);
        $imagePath = '/public/img/' . $nameImg;
    }

    $category = DB::table('categories')
        ->where('id', $request->category_id)
        ->value('name');

    // ОДНО вставление (удали первое)
    DB::table('products')->insert([
        'name' => $request->name,
        'image' => $imagePath,
        'description' => $request->description,
        'price' => $request->price,
        'category' => $category,
        'category_id' => $request->category_id,
        'year' => $request->year,
        'country' => $request->country,
        'model' => $request->model,
        'in_stock' => $request->in_stock,
        'user_id' => Auth::id(),
        'created_at' => now(),
        'updated_at' => now()
    ]);

    return redirect()->route('sell')->with([
        'msg' => 'Товар успешно добавлен!',
        'msg_type' => 'success'
    ]);
}

    public function updateProduct(Request $request)
    {
        // Проверяем, что пользователь - продавец
        if (Auth::user()->role != 1) {
            return redirect()->back()->with('error', 'Доступ запрещен');
        }

        $request->validate([
            'product_id' => 'required|integer',
            'name' => 'required|string|max:255',
            'model' => 'required|string|max:100',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|integer',
            'year' => 'nullable|integer',
            'country' => 'nullable|string|max:100',
            'in_stock' => 'nullable|integer|min:0',
        ]);

        // Проверяем, что товар принадлежит этому продавцу
        $product = DB::table('products')
            ->where('id', $request->product_id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$product) {
            return redirect()->back()->with('error', 'Товар не найден или у вас нет прав на его редактирование');
        }

        $data = [
            'name' => $request->name,
            'model' => $request->model,
            'description' => $request->description,
            'price' => $request->price,
            'category_id' => $request->category_id,
            'year' => $request->year,
            'country' => $request->country,
            'in_stock' => $request->in_stock ?? 0,
            'updated_at' => now()
        ];

        $category = DB::table('categories')->where('id', $request->category_id)->value('name');
        if ($category) {
            $data['category'] = $category;
        }

        if ($request->hasFile('image')) {
            $img = $request->file('image');
            $typeImg = $img->extension();
            $uniqName = Str::uuid();
            $nameImg = $uniqName . '.' . $typeImg;
            
            $folderPath = public_path('img');
            
            if (!File::exists($folderPath)) {
                File::makeDirectory($folderPath, 0755, true);
            }
            
            $img->move($folderPath, $nameImg);
            $data['image'] = '/public/img/' . $nameImg;
        }

        DB::table('products')
            ->where('id', $request->product_id)
            ->where('user_id', Auth::id())
            ->update($data);

        return redirect()->back()->with([
            'msg' => 'Товар успешно обновлен',
            'msg_type' => 'success'
        ]);
    }

    public function deleteProduct(Request $request)
    {
        // Проверяем, что пользователь - продавец
        if (Auth::user()->role != 1) {
            return redirect()->back()->with('error', 'Доступ запрещен');
        }

        $product_id = $request->product_id;

        // Проверяем, что товар принадлежит этому продавцу
        $product = DB::table('products')
            ->where('id', $product_id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$product) {
            return redirect()->back()->with('error', 'Товар не найден или у вас нет прав на его удаление');
        }

        // Удаляем связанные данные
        DB::table('order_cart')->where('products_id', $product_id)->delete();
        DB::table('reviews')->where('product_id', $product_id)->delete();
        DB::table('products')->where('id', $product_id)->delete();

        return redirect()->back()->with([
            'msg' => 'Товар успешно удален',
            'msg_type' => 'success'
        ]);
    }

    // Обновление статуса заказа
    public function updateOrderStatus(Request $request)
    {
        $request->validate([
            'order_id' => 'required|integer',
            'status' => 'required|string'
        ]);

        DB::table('orders')
            ->where('id', $request->order_id)
            ->update(['status' => $request->status]);

        return redirect()->back()->with([
            'msg' => 'Статус заказа обновлен',
            'msg_type' => 'success'
        ]);
    }
}