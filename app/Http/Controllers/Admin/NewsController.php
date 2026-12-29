<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    public function index() { $news = News::latest()->paginate(12); return view('admin.news.index', compact('news')); }
    public function create() { return view('admin.news.form', ['news' => new News()]); }
    public function store(Request $request)
    {
        $data = $this->validated($request); if ($request->hasFile('image')) $data['image'] = $request->file('image')->store('news', 'public');
        $data['slug'] = Str::slug($data['title']).'-'.Str::lower(Str::random(5)); $data['is_published'] = $request->boolean('is_published');
        if ($data['is_published'] && empty($data['published_at'])) $data['published_at'] = now();
        News::create($data); return redirect()->route('admin.news.index')->with('success', 'Berita berhasil ditambahkan.');
    }
    public function edit(News $news) { return view('admin.news.form', compact('news')); }
    public function update(Request $request, News $news)
    {
        $data = $this->validated($request); if ($request->hasFile('image')) { if ($news->image) Storage::disk('public')->delete($news->image); $data['image'] = $request->file('image')->store('news', 'public'); }
        $data['is_published'] = $request->boolean('is_published'); if ($data['is_published'] && empty($data['published_at'])) $data['published_at'] = now();
        $news->update($data); return redirect()->route('admin.news.index')->with('success', 'Berita berhasil diperbarui.');
    }
    public function destroy(News $news) { if ($news->image) Storage::disk('public')->delete($news->image); $news->delete(); return back()->with('success', 'Berita berhasil dihapus.'); }
    private function validated(Request $request): array { return $request->validate(['title' => ['required','string','max:180'], 'excerpt' => ['nullable','string','max:300'], 'content' => ['required','string'], 'image' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:3072'], 'published_at' => ['nullable','date']]); }
}
