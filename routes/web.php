<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/



Auth::routes();
Route::get('/banned', [App\Http\Controllers\BannedController::class, 'index'])->name('banned');
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/welcome', [App\Http\Controllers\NewController::class, 'welcome'])->name('welcome');
Route::get('/', [App\Http\Controllers\WhyController::class, 'why'])->name('why');
Route::get('/catalog', [App\Http\Controllers\CatalogController::class, 'catalog'])->name('catalog');
Route::get('/map', [App\Http\Controllers\MapController::class, 'map'])->name('map');
Route::get('/product/{id}', [App\Http\Controllers\ProductController::class, 'product'])->name('product');
Route::post('/product/{id}/review', [App\Http\Controllers\ProductController::class, 'addReview'])->name('product.review');
Route::get('/cart', [App\Http\Controllers\CartController::class, 'cart'])->name('cart');
Route::post('/buscket', [App\Http\Controllers\CartController::class, 'add'])->name('add_buscket');
Route::post('/remove', [App\Http\Controllers\CartController::class, 'remove'])->name('remove');
Route::post('/remove_add', [App\Http\Controllers\CartController::class, 'remove_add'])->name('remove_add');
Route::get('/orders', [App\Http\Controllers\OrdersController::class, 'orders'])->name('orders');
Route::get('/add_order', [App\Http\Controllers\CartController::class, 'add_order'])->name('add_order');
Route::post('/remove_orders', [App\Http\Controllers\OrdersController::class, 'removeOrders'])->name('removeOrders');
Route::get('/filter', [App\Http\Controllers\CatalogController::class, 'filter'])->name('filter');
Route::get('/sendReviews', [App\Http\Controllers\ReviewController::class, 'sendReviews'])->name('sendReviews');
Route::post('/sendReview', [App\Http\Controllers\ReviewController::class, 'sendReview'])->name('sendReview');
Route::post('/update-quantity', [App\Http\Controllers\CartController::class, 'updateQuantity'])->name('update.quantity');
Route::get('/admin', [App\Http\Controllers\AdminController::class, 'admin'])->name('admin');
Route::post('/remove_review', [App\Http\Controllers\AdminController::class, 'removeReview'])->name('removeReview');
Route::post('/admin/deleteProductReview', [App\Http\Controllers\AdminController::class, 'deleteProductReview'])->name('deleteProductReview');
Route::post('/admin/deleteProduct', [App\Http\Controllers\AdminController::class, 'deleteProduct'])->name('deleteProduct');
Route::post('/admin/deleteUser', [App\Http\Controllers\AdminController::class, 'deleteUser'])->name('deleteUser');
Route::post('/admin/deleteCategory', [App\Http\Controllers\AdminController::class, 'deleteCategory'])->name('deleteCategory');
Route::post('/admin/products/add', [App\Http\Controllers\AdminController::class, 'img'])->name('img');
Route::post('/admin/category/add', [App\Http\Controllers\AdminController::class, 'addCategory'])->name('addCategory');
Route::post('/admin/orders/update-batch', [App\Http\Controllers\AdminController::class, 'updateOrderStatusBatch'])->name('updateOrderStatusBatch');
Route::post('/admin/orders-delete', [App\Http\Controllers\AdminController::class, 'deleteOrder'])->name('deleteOrder');
Route::post('/admin/categories/update', [App\Http\Controllers\AdminController::class, 'updateCategory'])->name('updateCategory');
Route::post('/admin/product/update', [App\Http\Controllers\AdminController::class, 'updateProduct'])->name('updateProduct');
Route::post('/admin/user/update-status', [App\Http\Controllers\AdminController::class, 'updateUserStatus'])->name('updateUserStatus');
Route::post('/admin/users/update-batch', [App\Http\Controllers\AdminController::class, 'updateUsersBatch'])->name('updateUsersBatch');
Route::get('/sell', [App\Http\Controllers\SellController::class, 'sell'])->name('sell');
Route::get('/seller/dashboard', [App\Http\Controllers\SellController::class, 'sell'])->name('sell');
Route::post('/seller/add-product', [App\Http\Controllers\SellController::class, 'addProduct'])->name('seller.addProduct');
Route::post('/seller/update-product', [App\Http\Controllers\SellController::class, 'updateProduct'])->name('seller.updateProduct');
Route::post('/seller/delete-product', [App\Http\Controllers\SellController::class, 'deleteProduct'])->name('seller.deleteProduct');
Route::post('/admin/ban-user', [App\Http\Controllers\AdminController::class, 'banUser'])->name('banUser');
Route::post('/admin/update-users-ban-batch', [App\Http\Controllers\AdminController::class, 'updateUsersBanBatch'])->name('updateUsersBanBatch');
Route::post('/seller/update-order-status', [App\Http\Controllers\SellController::class, 'updateOrderStatus'])->name('seller.updateOrderStatus');
Route::get('/seller/{seller_id}/products', [App\Http\Controllers\CatalogController::class, 'sellerProducts'])->name('seller.products');