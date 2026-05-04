<?php

use Illuminate\Support\Facades\Route;

Route::get('/', 'App\Http\Controllers\HomeController@index')->name('home');

Route::get('/dashboard', function () {
    if (auth()->user()->is_admin) {
        return redirect()->route('admin.dashboard');
    }
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::get('/stores', 'App\Http\Controllers\StoreController@index')->name('stores.index');
Route::get('/stores/create', 'App\Http\Controllers\StoreController@create')->name('stores.create');
Route::post('/stores', 'App\Http\Controllers\StoreController@store')->name('stores.store');
Route::get('/stores/{slug}', 'App\Http\Controllers\StoreController@show')->name('stores.show');
Route::get('/offers', 'App\Http\Controllers\OfferController@index')->name('offers.index');
Route::get('/news', 'App\Http\Controllers\NewsController@index')->name('news.index');

Route::middleware('auth')->group(function () {
    Route::get('/profile', 'App\Http\Controllers\ProfileController@edit')->name('profile.edit');
    Route::patch('/profile', 'App\Http\Controllers\ProfileController@update')->name('profile.update');
    Route::delete('/profile', 'App\Http\Controllers\ProfileController@destroy')->name('profile.destroy');

    // Admin Routes
    Route::middleware('can:admin')->group(function () {
        Route::get('/admin', 'App\Http\Controllers\AdminController@dashboard')->name('admin.dashboard');
        Route::post('/admin/stores/{store}/approve', 'App\Http\Controllers\AdminController@approve')->name('admin.stores.approve');
        Route::post('/admin/users/{user}/toggle-status', 'App\Http\Controllers\AdminController@toggleUserStatus')->name('admin.users.toggle');
    });
});

require __DIR__.'/auth.php';
