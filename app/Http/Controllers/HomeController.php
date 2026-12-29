<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Potential;
use App\Models\VillageProfile;

class HomeController extends Controller
{
    public function index()
    {
        $profile = VillageProfile::first();
        $news = News::where('is_published', true)->whereNotNull('published_at')->where('published_at', '<=', now())->latest('published_at')->take(3)->get();
        $potentials = Potential::where('is_published', true)->where('is_featured', true)->latest()->take(3)->get();
        return view('home', compact('profile', 'news', 'potentials'));
    }
}
