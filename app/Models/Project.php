<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title', 'slug', 'type', 'category', 'thumbnail',
        'gallery', 'summary', 'case_study', 'tools',
        'live_url', 'repo_url', 'is_featured', 'sort_order',
    ];

    protected $casts = [
        'gallery' => 'array',
        'tools' => 'array',
        'is_featured' => 'boolean',
    ];
}