<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Converse\Facades\Converse;

Route::inertia('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';

Route::get('chat', function (Request $request) {
    return Inertia::render('chat', [
        'chat' => Converse::chat('assistant', new: $request->session()->has('new_conversation')),
    ]);
})->middleware(['auth', 'verified'])->name('chat');

Route::post('chat/new', function () {
    return to_route('chat')->with('new_conversation', true);
})->middleware(['auth', 'verified'])->name('chat.new');
