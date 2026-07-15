<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LandingSection extends Model
{
    // Tambahkan 'updated_by' ke dalam array mass assignment
    protected $fillable = ['section_id', 'section_title', 'is_published', 'content', 'updated_by'];

    protected $casts = [
        'content' => 'array',
        'is_published' => 'boolean',
    ];
}
