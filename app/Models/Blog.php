<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\BlogCategory;

class Blog extends Model
{
    protected $fillable = ['category_id', 'title', 'slug', 'excerpt', 'content', 'image', 'published_at'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(BlogCategory::class);
    }
}
