<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

// 診断サイトのメインページ
Volt::route('/', 'diagnosis')->name('home');

// 管理者用ルート
Route::middleware(['auth'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');

    // 質問管理
    Volt::route('admin/questions', 'admin.questions')->name('admin.questions');

    // 設定関連
    Route::redirect('settings', 'settings/profile');
    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');
});

require __DIR__ . '/auth.php';
