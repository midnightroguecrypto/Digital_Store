<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class AdminController extends Controller
{
    public function admin()
    {
                if (Auth::user()->admin != 1) {
            abort(403, 'Доступ запрещен. Только для администраторов.');
        }

        $products = DB::table('products')
            ->orderBy('created_at', 'desc')
            ->get();
        
        $reviews = DB::table('feedback')
            ->select('feedback.*', 'users.name as user_name')
            ->leftJoin('users', 'feedback.user_id', '=', 'users.id')
            ->orderBy('feedback.created_at', 'desc')
            ->get();

        $users_info = DB::table('users')->get();

        $reviews_prod = DB::table('reviews')
            ->join('products', 'products.id', '=', 'reviews.product_id')
            ->join('users', 'users.id', '=', 'reviews.user_id')
            ->select(
                'reviews.*',
                'products.name as product_name',
                'products.image as product_image',
                'users.name as user_name',
                'users.email as user_email'
            )
            ->get();

        $products = DB::table('products')
            ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
            ->select('products.*', 'categories.name as category_name')
            ->orderBy('products.created_at', 'desc')
            ->get();
        
        $categories = DB::table('categories')->orderBy('name')->get();
        
        $orders = DB::table('orders')
            ->orderBy('created_at', 'desc')
            ->get();

        foreach ($orders as $order) {
            $user = DB::table('users')
                ->where('id', $order->user_id)
                ->first();
            $order->user_name = $user ? $user->name : 'Неизвестный';
            $order->user_email = $user ? $user->email : 'Неизвестный';
            
            $order->products = DB::table('order_cart')
                ->select(
                    'products.id as product_id',
                    'products.name as product_name',
                    'products.image as product_image',
                    'order_cart.quantity',
                    'order_cart.unit_price',
                    DB::raw('order_cart.quantity * order_cart.unit_price as item_total')
                )
                ->join('products', 'products.id', '=', 'order_cart.products_id')
                ->where('order_cart.order_id', $order->id)
                ->get();
            
            $order->total_amount = $order->products->sum('item_total');
            $order->total_items = $order->products->sum('quantity');
        }

        return view('admin', [
            'reviews' => $reviews,
            'users_info' => $users_info,
            'reviews_prod' => $reviews_prod,
            'products' => $products,
            'categories' => $categories,
            'orders' => $orders,
        ]);
    }

    // МЕТОД ДОБАВЛЕНИЯ ТОВАРА (img)
    public function img(Request $request)
    {
                if (Auth::user()->admin != 1) {
            abort(403, 'Доступ запрещен');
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
        } else {
            $imagePath = '/public/img/default-product.jpg';
        }

        $category = DB::table('categories')
            ->where('id', $request->category_id)
            ->value('name');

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

        return redirect()->route('admin')->with([
            'msg' => 'Товар успешно добавлен!',
            'msg_type' => 'success'
        ]);
    }

    // МЕТОД ДОБАВЛЕНИЯ КАТЕГОРИИ
    public function addCategory(Request $request)
    {
                if (Auth::user()->admin != 1) {
            abort(403, 'Доступ запрещен');
        }
        $request->validate([
            'category_name' => 'required|string|max:255',
            'category_description' => 'nullable|string|max:1000'
        ]);

        DB::table('categories')->insert([
            'name' => $request->category_name,
            'description' => $request->category_description,
            'created_at' => now(),
        ]);

        return redirect()->route('admin')->with([
            'msg' => 'Категория успешно добавлена!',
            'msg_type' => 'success'
        ]);
    }

    // МЕТОД УДАЛЕНИЯ ОТЗЫВА О САЙТЕ
    public function removeReview(Request $request)
    {
                if (Auth::user()->admin != 1) {
            abort(403, 'Доступ запрещен');
        }
        $reviewId = $request->input('review_id');
        DB::table('feedback')->where('id', $reviewId)->delete();
       
        return redirect()->back()->with('success', 'Отзыв о сайте удален');
    }

    // МЕТОД УДАЛЕНИЯ ОТЗЫВА О ТОВАРЕ
    public function deleteProductReview(Request $request)
    {
                if (Auth::user()->admin != 1) {
            abort(403, 'Доступ запрещен');
        }
        $review_id = $request->review_id;
        DB::table('reviews')->where('id', $review_id)->delete();
        
        return redirect()->back()->with('success', 'Отзыв о товаре удален');
    }

    // МЕТОД УДАЛЕНИЯ ТОВАРА
    public function deleteProduct(Request $request)
    {
                if (Auth::user()->admin != 1) {
            abort(403, 'Доступ запрещен');
        }
        $product_id = $request->product_id;
        
        DB::table('order_cart')->where('products_id', $product_id)->delete();
        DB::table('orders')->whereNotIn('id', function($query) {
            $query->select('order_id')->from('order_cart');
        })->delete();
        DB::table('reviews')->where('product_id', $product_id)->delete();
        DB::table('products')->where('id', $product_id)->delete();
        
        return redirect()->back()->with('msg', 'Товар успешно удален')->with('msg_type', 'success');
    }

    // МЕТОД УДАЛЕНИЯ ПОЛЬЗОВАТЕЛЯ
    public function deleteUser(Request $request)
    {
                if (Auth::user()->admin != 1) {
            abort(403, 'Доступ запрещен');
        }
        $users_id = $request->users_id;
          
        DB::table('order_cart')
            ->join('orders', 'orders.id', '=', 'order_cart.order_id')
            ->where('orders.user_id', $users_id)
            ->delete();
        
        DB::table('orders')->where('user_id', $users_id)->delete();
        DB::table('users')->where('id', $users_id)->delete();
        
        return redirect()->back()->with('msg', 'Пользователь успешно удален')->with('msg_type', 'success');
    }

    // МЕТОД УДАЛЕНИЯ КАТЕГОРИИ
    public function deleteCategory(Request $request)
    {
                if (Auth::user()->admin != 1) {
            abort(403, 'Доступ запрещен');
        }
        $category_id = $request->category_id;
        $products_count = DB::table('products')->where('category_id', $category_id)->count();
        
        if ($products_count > 0) {
            return redirect()->back()->with([
                'msg' => 'Нельзя удалить категорию: в ней есть товары (' . $products_count . ' шт.)',
                'msg_type' => 'danger'
            ]);
        }
        DB::table('categories')->where('id', $category_id)->delete();
        
        return redirect()->back()->with('msg', 'Категория успешно удалена')->with('msg_type', 'success');
    }

    // МЕТОД УДАЛЕНИЯ ЗАКАЗА
    public function deleteOrder(Request $request)
    {
                if (Auth::user()->admin != 1) {
            abort(403, 'Доступ запрещен');
        }
        $order_id = $request->order_id;
        DB::table('order_cart')->where('order_id', $order_id)->delete();
        DB::table('orders')->where('id', $order_id)->delete();
        
        return redirect()->back()->with([
            'msg' => 'Заказ успешно удален',
            'msg_type' => 'success'
        ]);
    }

    // МЕТОД ОБНОВЛЕНИЯ СТАТУСОВ ЗАКАЗОВ
    public function updateOrderStatusBatch(Request $request)
    {
                if (Auth::user()->admin != 1) {
            abort(403, 'Доступ запрещен');
        }
        $statuses = $request->input('status', []);
        
        foreach ($statuses as $orderId => $status) {
            DB::table('orders')
                ->where('id', $orderId)
                ->update(['status' => $status]);
        }
        
        return redirect()->back()->with([
            'msg' => 'Статусы заказов обновлены',
            'msg_type' => 'success'
        ]);
    }

    // МЕТОД ОБНОВЛЕНИЯ КАТЕГОРИИ
    public function updateCategory(Request $request)
    {
                if (Auth::user()->admin != 1) {
            abort(403, 'Доступ запрещен');
        }
        $request->validate([
            'category_id' => 'required|integer',
            'category_name' => 'required|string|max:255',
            'category_description' => 'nullable|string'
        ]);

        $oldCategory = DB::table('categories')
            ->where('id', $request->category_id)
            ->value('name');

        DB::table('categories')
            ->where('id', $request->category_id)
            ->update([
                'name' => $request->category_name,
                'description' => $request->category_description,
            ]);
        
        DB::table('products')
            ->where('category', $oldCategory)
            ->update(['category' => $request->category_name]);
        
        return redirect()->back()->with([
            'msg' => 'Категории обновлены',
            'msg_type' => 'success'
        ]);
    }

    // МЕТОД ОБНОВЛЕНИЯ ТОВАРА
    public function updateProduct(Request $request)
    {
                if (Auth::user()->admin != 1) {
            abort(403, 'Доступ запрещен');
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
            ->update($data);

        return redirect()->back()->with([
            'msg' => 'Товар успешно обновлен',
            'msg_type' => 'success'
        ]);
    }

    // МЕТОД ОБНОВЛЕНИЯ СТАТУСА ПОЛЬЗОВАТЕЛЯ (АДМИН)
    public function updateUserStatus(Request $request)
    {
                if (Auth::user()->admin != 1) {
            abort(403, 'Доступ запрещен');
        }
        $request->validate([
            'user_id' => 'required|integer',
            'admin' => 'required|in:0,1'
        ]);

        DB::table('users')
            ->where('id', $request->user_id)
            ->update([
                'admin' => $request->admin
            ]);

        $role = $request->admin == 1 ? 'администратора' : 'пользователя';
        
        return redirect()->back()->with([
            'msg' => "Статус пользователя изменен на $role",
            'msg_type' => 'success'
        ]);
    }

    // МЕТОД МАССОВОГО ОБНОВЛЕНИЯ ПОЛЬЗОВАТЕЛЕЙ
    public function updateUsersBatch(Request $request)
    {
                if (Auth::user()->admin != 1) {
            abort(403, 'Доступ запрещен');
        }
        $admins = $request->input('admin', []);
        
        foreach ($admins as $userId => $adminValue) {
            DB::table('users')
                ->where('id', $userId)
                ->update(['admin' => $adminValue]);
        }
        
        return redirect()->back()->with([
            'msg' => 'Роли пользователей обновлены',
            'msg_type' => 'success'
        ]);
    }

    // МЕТОД БАНА ПОЛЬЗОВАТЕЛЯ
    public function banUser(Request $request)
    {
                if (Auth::user()->admin != 1) {
            abort(403, 'Доступ запрещен');
        }
        $request->validate([
            'user_id' => 'required|integer',
            'ban' => 'required|in:0,1'
        ]);

        DB::table('users')
            ->where('id', $request->user_id)
            ->update([
                'ban' => $request->ban
            ]);

        $status = $request->ban == 1 ? 'забанен' : 'разбанен';
        
        return redirect()->back()->with([
            'msg' => "Пользователь успешно $status",
            'msg_type' => 'success'
        ]);
    }

    // МЕТОД МАССОВОГО ОБНОВЛЕНИЯ БАНОВ
    public function updateUsersBanBatch(Request $request)
    {
                if (Auth::user()->admin != 1) {
            abort(403, 'Доступ запрещен');
        }
        $bans = $request->input('ban', []);
        
        foreach ($bans as $userId => $banValue) {
            DB::table('users')
                ->where('id', $userId)
                ->update(['ban' => $banValue]);
        }
        
        return redirect()->back()->with([
            'msg' => 'Статусы банов пользователей обновлены',
            'msg_type' => 'success'
        ]);
    }
}