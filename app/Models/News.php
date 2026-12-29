<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class News extends Model
{
    protected $fillable = ['title', 'slug', 'excerpt', 'content', 'image', 'published_at', 'is_published'];
    protected function casts(): array { return ['published_at' => 'datetime', 'is_published' => 'boolean']; }
    protected static function booted(): void { static::creating(function ($news) { if (!$news->slug) $news->slug = Str::slug($news->title).'-'.Str::lower(Str::random(5)); }); }
    public function getRouteKeyName(): string { return 'slug'; }
}
