<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;

Route::get('/', function () {
    $products = [
        [
            'name' => 'Ikan Guppy Dragon',
            'price' => 75000,
            'image' => 'https://via.placeholder.com/300x200/007bff/ffffff?text=Guppy+Dragon',
            'category' => 'Guppy'
        ],
        [
            'name' => 'Ikan Cupang Cendol', 
            'price' => 85000,
            'image' => 'https://via.placeholder.com/300x200/dc3545/ffffff?text=Cupang+Cendol',
            'category' => 'Cupang'
        ],
        [
            'name' => 'Cupang Halfmoon (HM)',
            'price' => 120000,
            'image' => 'https://via.placeholder.com/300x200/dc3545/ffffff?text=Cupang+HM',
            'category' => 'Cupang'
        ],
        [
            'name' => 'Guppy Black Molly',
            'price' => 55000,
            'image' => 'https://via.placeholder.com/300x200/343a40/ffffff?text=Black+Molly',
            'category' => 'Guppy'
        ],
        [
            'name' => 'Guppy Gold Slayer',
            'price' => 95000,
            'image' => 'https://via.placeholder.com/300x200/ffc107/000000?text=Gold+Slayer',
            'category' => 'Guppy'
        ],
        [
            'name' => 'Danio Slayer',
            'price' => 65000,
            'image' => 'https://via.placeholder.com/300x200/17a2b8/ffffff?text=Danio+Slayer',
            'category' => 'Danio'
        ],
        [
            'name' => 'Ikan Molly',
            'price' => 35000,
            'image' => 'https://via.placeholder.com/300x200/6f42c1/ffffff?text=Molly',
            'category' => 'Molly'
        ],
        [
            'name' => 'Ikan Plati',
            'price' => 30000,
            'image' => 'https://via.placeholder.com/300x200/e83e8c/ffffff?text=Plati',
            'category' => 'Plati'
        ],
        [
            'name' => 'Angel Fish',
            'price' => 45000,
            'image' => 'https://via.placeholder.com/300x200/20c997/ffffff?text=Angel+Fish',
            'category' => 'Angel Fish'
        ]
    ];
    
    $latestArticles = \App\Models\Article::where('is_published', true)
        ->orderBy('created_at', 'desc')
        ->limit(3)
        ->get();
    
    return view('welcome', compact('products', 'latestArticles'));
});

Route::get('/toko', function () {
    return redirect('/');
});

Route::get('/tentang', function () {
    return view('tentang');
});

// Blog Routes
Route::get('/blog', [ArticleController::class, 'index'])->name('blog.index');
Route::get('/blog/{article}', [ArticleController::class, 'show'])->name('blog.show');