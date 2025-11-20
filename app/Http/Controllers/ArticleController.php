<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::where('is_published', true)
            ->orderBy('created_at', 'desc')
            ->paginate(6);
            
        return view('articles.index', compact('articles'));
    }

    public function show(Article $article)
    {
        // Increment view count
        $article->increment('view_count');
        
        $relatedArticles = Article::where('is_published', true)
            ->where('id', '!=', $article->id)
            ->inRandomOrder()
            ->limit(3)
            ->get();

        return view('articles.show', compact('article', 'relatedArticles'));
    }
}