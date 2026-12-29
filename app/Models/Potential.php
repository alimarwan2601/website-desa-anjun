<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Potential extends Model
{
    protected $fillable = ['title', 'slug', 'category', 'summary', 'description', 'image', 'location', 'is_featured', 'is_published'];
    protected function casts(): array { return ['is_featured' => 'boolean', 'is_published' => 'boolean']; }
    protected static function booted(): void { static::creating(function ($item) { if (!$item->slug) $item->slug = Str::slug($item->title).'-'.Str::lower(Str::random(5)); }); }
}
