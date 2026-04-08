<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| 
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
| 
*/

// Frontend Routes
Route::get('/', [FrontendController::class, 'index'])->name('home');
Route::get('/products/{categorySlug?}', [FrontendController::class, 'products'])->name('products');
Route::get('/product/{slug}', [FrontendController::class, 'product'])->name('product');
Route::get('/contact', [FrontendController::class, 'contact'])->name('contact');
Route::post('/contact', [FrontendController::class, 'sendMessage'])->name('contact.send');

// Admin Routes
Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminController::class, 'login'])->name('admin.login');
    Route::post('/login', [AdminController::class, 'authenticate'])->name('admin.authenticate');
    
    // Protected Routes
    Route::middleware(function ($request, $next) {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        return $next($request);
    })->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::post('/logout', [AdminController::class, 'logout'])->name('admin.logout');
        
        // Category Routes
        Route::get('/categories', [AdminController::class, 'categories'])->name('admin.categories');
        Route::get('/categories/add', [AdminController::class, 'addCategory'])->name('admin.categories.add');
        Route::post('/categories/add', [AdminController::class, 'addCategory']);
        Route::get('/categories/edit/{id}', [AdminController::class, 'editCategory'])->name('admin.categories.edit');
        Route::post('/categories/edit/{id}', [AdminController::class, 'editCategory']);
        Route::get('/categories/delete/{id}', [AdminController::class, 'deleteCategory'])->name('admin.categories.delete');
        
        // Product Routes
        Route::get('/products', [AdminController::class, 'products'])->name('admin.products');
        Route::get('/products/add', [AdminController::class, 'addProduct'])->name('admin.products.add');
        Route::post('/products/add', [AdminController::class, 'addProduct']);
        Route::get('/products/edit/{id}', [AdminController::class, 'editProduct'])->name('admin.products.edit');
        Route::post('/products/edit/{id}', [AdminController::class, 'editProduct']);
        Route::get('/products/delete/{id}', [AdminController::class, 'deleteProduct'])->name('admin.products.delete');
        
        // Message Routes
        Route::get('/messages', [AdminController::class, 'messages'])->name('admin.messages');
        Route::get('/messages/mark-read/{id}', [AdminController::class, 'markMessageAsRead'])->name('admin.messages.mark-read');
        Route::get('/messages/export', [AdminController::class, 'exportMessages'])->name('admin.messages.export');
        
        // Page Views Routes
        Route::get('/page-views', [AdminController::class, 'pageViews'])->name('admin.page-views');
    });
});
