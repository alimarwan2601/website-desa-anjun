<?php

namespace App\Http\Controllers;

use App\Models\News;

class NewsController extends Controller
{
    public function index() { $news = News::where('is_published', true)->whereNotNull('published_at')->where('published_at', '<=', now())->latest('published_at')->paginate(9); return view('news.index', compact('news')); }
    public function show(News $news) { abort_unless($news->is_published && $news->published_at && $news->published_at->lte(now()), 404); return view('news.show', compact('news')); }
}
