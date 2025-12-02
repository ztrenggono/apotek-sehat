<?php

use App\Http\Controllers\MedicineController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\UserController;
use App\Models\Order;
use Illuminate\Support\Facades\Route;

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

use App\Http\Controllers\HomeController;

Route::middleware('IsGuest')->group(function() {
    Route::get('/', [HomeController::class, 'index'])->name('landing');
    Route::get('/landing2', [HomeController::class, 'landing2'])->name('landing2');
    Route::get('/login', function () {
        return view('login');
    })->name('login');
    Route::get('/register', [UserController::class, 'register'])->name('register');
});

Route::post('/login', [UserController::class, 'loginAuth'])->name('login.auth');
Route::post('/register', [UserController::class, 'registerAuth'])->name('register.auth');

Route::get('/error-permission', function () {
    return view('errors.permission');
})->name('error.permission');

Route::middleware('IsLogin')->group(function(){
    Route::get('/logout', [UserController::class, 'logout'])->name('logout');
    Route::get('/home', function(){
        return view('home');
    })->name('home.page');
});

Route::middleware(['IsLogin', 'IsAdmin'])->group(function(){
    Route::prefix('/medicine')->name('medicine.')->group(function(){
        Route::get('/create', [MedicineController::class, 'create'])->name('create');
        Route::post('/store', [MedicineController::class, 'store'])->name('store');
        Route::get('/', [MedicineController::class, 'index'])->name('home');
        Route::get('/{id}', [MedicineController::class, 'edit'])->name('edit');
        Route::patch('/{id}', [MedicineController::class, 'update'])->name('update');
        Route::delete('/{id}', [MedicineController::class, 'destroy'])->name('delete');
        Route::get('/data/stock', [MedicineController::class, 'stock'])->name('stock');
        Route::get('/data/stock/{id}', [MedicineController::class, 'stockEdit'])->name('stock.edit');
        Route::patch('/data/stock/{id}', [MedicineController::class, 'stockUpdate'])->name('stock.update');
    });

    Route::prefix('/user')->name('user.')->group(function(){
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/store', [UserController::class, 'store'])->name('store');
        Route::get('/', [UserController::class, 'index'])->name('home');
        Route::get('/{id}', [UserController::class, 'edit'])->name('edit');
        Route::patch('/{id}', [UserController::class, 'update'])->name('update');
        Route::delete('/{id}', [UserController::class, 'destroy'])->name('delete');
    });

    Route::prefix('/order')->name('order.')->group(function(){
        Route::get('/data', [OrderController::class, 'data'])->name('data');
        Route::get('/export-excel', [OrderController::class, 'exportExcel'])->name('export-excel');
        Route::get('/search', [OrderController::class, 'search'])->name('search');
        Route::get('/download/{id}', [OrderController::class, 'downloadPDF'])->name('download');
        Route::get('/details/{id}', [OrderController::class, 'getOrderDetails'])->name('details');
    });
    
});

Route::middleware(['IsLogin', 'IsKasir'])->group(function(){
    Route::prefix('/kasir')->name('kasir.')->group(function() {
       Route::prefix('/order')->name('order.')->group(function() {
         Route::get('/', [OrderController::class, 'index'])->name('index');
         Route::get('/create', [OrderController::class, 'create'])->name('create');
         Route::post('/store', [OrderController::class, 'store'])->name('store');
         Route::get('/print/{id}', [OrderController::class, 'print'])->name('print');
         Route::get('/download/{id}', [OrderController::class, 'downloadPDF'])->name('download');
         Route::get('/medicine/{id}', [OrderController::class, 'getMedicine'])->name('getMedicine');
         Route::post('/check-stock', [OrderController::class, 'checkStock'])->name('checkStock');
        });
     });
});