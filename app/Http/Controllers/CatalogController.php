<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CatalogController extends Controller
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
    public function catalog(Request $request)
    {
        $products = DB::table('products')
            ->leftJoin('users', 'products.user_id', '=', 'users.id')
            ->select(
                'products.*',
                'users.name as seller_name',
                'users.id as seller_id',
                'users.created_at as seller_registered_at'
            );
        
        // Фильтр по названию товара
        if ($request->has('name')) {
            $name = $request->input('name');
            $products = $products->where('products.name', 'like', '%' . $name . '%');
        }
        
        // Фильтр по категории
        if ($request->has('category')) {
            $category = $request->input('category');
            if ($category != '') {
                $products = $products->where('products.category', $category);
            }
        }
        
        // Сортировка
        $sort = $request->input('sort', 'id_desc');
        if ($sort == 'price_asc') {
            $products = $products->orderBy('products.price', 'asc');
        } elseif ($sort == 'price_desc') {
            $products = $products->orderBy('products.price', 'desc');
        } elseif ($sort == 'name_asc') {
            $products = $products->orderBy('products.name', 'asc');
        } elseif ($sort == 'name_desc') {
            $products = $products->orderBy('products.name', 'desc');
        } else {
            $products = $products->orderBy('products.id', 'desc');
        }
        
        $products = $products->get();
        
        // Получаем категории из таблицы categories
        $categories = DB::table('categories')
            ->select('name as category_name')
            ->orderBy('name')
            ->get();
        
        // Собираем информацию о всех продавцах для поп-ап окон
        $sellersInfo = [];
        foreach ($products as $product) {
            if ($product->seller_id && !isset($sellersInfo[$product->seller_id])) {
                $seller = DB::table('users')
                    ->where('id', $product->seller_id)
                    ->select('id', 'name', 'created_at')
                    ->first();
                
                if ($seller) {
                    $productsCount = DB::table('products')
                        ->where('user_id', $seller->id)
                        ->count();
                    
                    $sellersInfo[$seller->id] = [
                        'name' => $seller->name,
                        'registered_at' => date('d.m.Y', strtotime($seller->created_at)),
                        'products_count' => $productsCount
                    ];
                }
            }
        }
        
        return view('catalog', [
            'products' => $products,
            'categories' => $categories,
            'sellersInfo' => $sellersInfo
        ]);
    }
}