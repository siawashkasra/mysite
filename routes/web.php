<?php

use Illuminate\Support\Facades\Route;
use App\Models\News;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/news', function () {
    $news = News::orderBy('published_date', 'desc')->get();
    return view('news', ['news' => $news]);
})->name('news.index');

Route::get('/news/{id}', function ($id) {
    $article = News::findOrFail($id);
    $relatedArticles = News::where('id', '!=', $id)
        ->orderBy('published_date', 'desc')
        ->get();
    return view('news-detail', ['article' => $article, 'relatedArticles' => $relatedArticles]);
})->name('news.show');
