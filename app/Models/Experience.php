<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    protected $fillable = [
        'title',
        'category',
        'year',
        'organization',
        'description',
        'image_path',
        'icon',
        'gradient',
        'sort_order',
    ];
}