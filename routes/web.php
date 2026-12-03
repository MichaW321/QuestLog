<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;

Route::get('/', HomeController::class)->name('home');

//For SEO
Route::get('/sitemap.xml', function () {
    // Add /privacy and /terms here once those pages exist.
    $urls = [route('home')];

    $items = collect($urls)
        ->map(fn($url) => '<url><loc>' . e($url) . '</loc></url>')
        ->implode('');

    return response(
        '<?xml version="1.0" encoding="UTF-8"?>'
            . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . $items . '</urlset>',
        200,
        ['Content-Type' => 'application/xml'],
    );
});

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
});
