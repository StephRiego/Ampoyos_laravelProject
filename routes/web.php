<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Settings\Profile;
use App\Livewire\Settings\Passwords;
use Illuminate\Support\Facades\Appearance;
use App\Http\Controllers\StudentController;

Route::get('/', function() {
     return view('welcome');
})->name('home');

Route::resource('students', StudentController::class)->except(['create', 'edit']);

Route::get('/dashboard', [StudentController::class, 'index'])->name('dashboard');
Route::post('/students', [StudentController::class, 'store'])->name('students.store');




Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', [Profile::class, 'render'])->name('profile.edit');
    Route::get('settings/password', [Passwords::class, 'render'])->name('password.edit');
    // Remove or replace the appearance route as needed
});

require __DIR__.'/auth.php';
