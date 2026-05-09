<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MasterItemsController;
use App\Http\Controllers\CategoryItemsController;
use App\Http\Controllers\HomeController;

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

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::prefix('master-items')->controller(MasterItemsController::class)->group(
    function () {
        Route::get('/', 'index');
        Route::get('/search', 'search');
        Route::get('/form/{method}/{id?}', 'formView');
        Route::post('/form/{method}/{id?}', 'formSubmit');
        Route::get('/view/{kode}', 'singleView');
        Route::delete('/{id}', 'delete');
        Route::get('/export-pdf', 'exportPDF');
        Route::get('/update-random-data', 'updateRandomData');
    }
);

// Category Item
Route::prefix('category-items')->controller(CategoryItemsController::class)->group(
    function () {
        Route::get('/', 'index');
        Route::get('/search', 'search');
        Route::get('/view/{kode}', 'singleView');
        Route::get('/form/{method}/{id?}', 'formView');
        Route::post('/form/{method}/{id?}', 'formSubmit');
        Route::delete('/{id}', 'delete');
        Route::get(
            'category-items/pdf/{kode}',
            'exportPDF'
        );
    }
);
