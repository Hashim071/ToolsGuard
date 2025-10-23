<?php

use Illuminate\Support\Facades\Route;
use Symfony\Component\Mime\Part\File;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InOut\InOutController;
use App\Http\Controllers\Admin\Invoice\InvoiceController;
use App\Http\Controllers\Admin\Product\ProductController;
use App\Http\Controllers\Admin\Setting\SettingController;
use App\Http\Controllers\Admin\Category\CategoryController;
use App\Http\Controllers\Manager\ManagerDashboardController;
use App\Http\Controllers\Manager\InOut\ManagerInOutController;
use App\Http\Controllers\Manager\Product\AllProductController;
use App\Http\Controllers\Manager\Category\AllCategoryController;

// Route::get('/run-storage-link', function () {
//     try {
//         $target = storage_path('app/public');
//         $link = public_path('storage');

//         // Check if the target directory exists
//         if (!File::exists($target)) {
//             return redirect()->back()->withErrors(['message' => 'Target directory does not exist: ' . $target]);
//         }

//         // Delete the existing 'storage' link or folder if it exists
//         if (File::exists($link)) {
//             File::deleteDirectory($link); // Deletes the existing folder or symlink
//         }

//         // Manually copy files to the public 'storage' directory
//         File::copyDirectory($target, $link);

//         return redirect()->back()->with('success', 'Storage link created successfully! Existing folder was deleted, and new files were copied.');
//     } catch (Exception $e) {
//         return redirect()->back()->withErrors(['message' => $e->getMessage()]);
//     }
// })->name('run-storage-link');


Route::get('/', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login'])->name('login.submit');
Route::post('logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/auth/google', [LoginController::class, 'redirectToGoogle'])->name('login.google');
Route::get('/auth/google/callback', [LoginController::class, 'handleGoogleCallback'])->name('login.google.callback');
Route::get('/forgot-password', [LoginController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('/forgot-password', [LoginController::class, 'handleForgotPassword'])->name('password.email');
Route::get('/reset-password/{email}', [LoginController::class, 'showResetPasswordForm'])->name('password.reset');
Route::post('/reset-password', [LoginController::class, 'handleResetPassword'])->name('password.update');




// Admin Routes
Route::middleware(['role:admin', 'prevent-back-history'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::put('categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
    Route::post('categories/import', [CategoryController::class, 'import'])->name('categories.import');
    Route::get('categories/export', [CategoryController::class, 'export'])->name('categories.export');


    // Admin Products
    Route::get('admin/products/export', [ProductController::class, 'export'])->name('products.export');
    Route::post('admin/products/import', [ProductController::class, 'import'])->name('products.import');
    Route::get('admin/products', [ProductController::class, 'index'])->name('products.index');
    Route::post('admin/products', [ProductController::class, 'store'])->name('products.store');
    Route::put('admin/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('admin/products/bulk-destroy', [ProductController::class, 'bulkDestroy'])->name('products.bulkDestroy');
    Route::delete('admin/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');


    Route::get('inout', [InOutController::class, 'index'])->name('inout.index');
    Route::post('inout/in', [InOutController::class, 'storeIn'])->name('inout.storeIn');
    Route::post('inout/out', [InOutController::class, 'storeOut'])->name('inout.storeOut');
    Route::put('inout/{inout}', [InOutController::class, 'update'])->name('inout.update');
    Route::delete('inout/{inout}', [InOutController::class, 'destroy'])->name('inout.destroy');
    Route::get('inout/export', [InOutController::class, 'export'])->name('inout.export');


    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');


    Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');   // Show all invoices
    Route::post('/invoices', [InvoiceController::class, 'store'])->name('invoices.store'); // Store new invoice
    Route::put('/invoices/{invoice}', [InvoiceController::class, 'update'])->name('invoices.update');
    Route::delete('/invoices/{id}', [InvoiceController::class, 'destroy'])->name('invoices.destroy'); // Delete invoice
    // web.php
    Route::get('/invoices/{invoice}', [InvoiceController::class, 'show'])->name('invoices.show');
    Route::get('/invoices/{id}/download', [InvoiceController::class, 'download'])->name('invoices.download');





    // Add other admin routes here
});

// Manager Routes
Route::middleware(['role:manager', 'prevent-back-history'])->group(function () {
    Route::get('/manager/dashboard', [ManagerDashboardController::class, 'index'])
        ->name('manager.dashboard');

    Route::get('manager/categories', [AllCategoryController::class, 'index'])->name('manager.categories.index');
    Route::post('manager/categories', [AllCategoryController::class, 'store'])->name('manager.categories.store');
    Route::put('manager/categories/{category}', [AllCategoryController::class, 'update'])->name('manager.categories.update');
    Route::delete('manager/categories/{category}', [AllCategoryController::class, 'destroy'])->name('manager.categories.destroy');
    Route::post('manager/categories/import', [AllCategoryController::class, 'import'])->name('manager.categories.import');
    Route::get('manager/categories/export', [AllCategoryController::class, 'export'])->name('manager.categories.export');


    Route::get('manager/products', [AllProductController::class, 'index'])->name('manager.products.index');
    Route::post('manager/products', [AllProductController::class, 'store'])->name('manager.products.store');
    Route::put('manager/products/{product}', [AllProductController::class, 'update'])->name('manager.products.update');
    Route::post('manager/products/import', [AllProductController::class, 'import'])->name('manager.products.import');
    Route::get('manager/products/export', [AllProductController::class, 'export'])->name('manager.products.export');


    Route::get('manager/inout', [ManagerInOutController::class, 'index'])->name('manager.inout.index');
    Route::post('manager/inout/in', [ManagerInOutController::class, 'storeIn'])->name('manager.inout.storeIn');
    Route::post('manager/inout/out', [ManagerInOutController::class, 'storeOut'])->name('manager.inout.storeOut');
    Route::get('manager/inout/export', [ManagerInOutController::class, 'export'])->name('manager.inout.export');
});
