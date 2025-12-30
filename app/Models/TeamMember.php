<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    
    protected $fillable = [
        'name',
        'designation_id',
        'email',
        'photo',
        'category_id',
        'social_links'
    ];

    protected $casts = [
        'social_links' => 'array',
    ];
}
