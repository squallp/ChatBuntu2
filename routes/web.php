<?php

use App\Http\Livewire\Chat;
use App\Http\Livewire\Contacts;
use App\Http\Livewire\Profile;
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

Route::get('/', function () {
    // If the user is logged in, redirect them to the chats page.
    if (auth()->check()) {
        return redirect()->route('chats');
    }
    return view('auth.login');
});

Route::middleware(['auth'])->group(function () {
    // The main chat interface. The {user} parameter is optional.
    Route::get('/chats/{userId?}', Chat::class)->name('chats');

    // Other application routes
    Route::get('/contacts', Contacts::class)->name('contacts');
    Route::get('/profile', Profile::class)->name('profile.edit');
});

require __DIR__.'/auth.php';