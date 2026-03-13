<?php

use App\Livewire\StartLocationShare;
use Illuminate\Support\Facades\Route;

// トップ画面: ログイン不要で位置情報共有を開始
Route::get('/', StartLocationShare::class)->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
