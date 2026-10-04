<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Traits\HasSeo;
use App\Traits\HasTranslations;
use App\Traits\LogsActivity;

class Blog extends Model
{
    use HasFactory, HasSeo, HasTranslations, LogsActivity;

    protected $translatable = ['title', 'excerpt', 'content'];

    protected $guarded = [];

    protected $casts = [
        'published_date' => 'datetime',
        'is_featured' => 'boolean',
        'tags' => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
