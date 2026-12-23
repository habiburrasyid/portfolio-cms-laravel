<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'name',
        'short_name',
        'role_headline',
        'hero_description',
        'about_paragraph_1',
        'about_paragraph_2',
        'avatar_path',
        'cv_url',
        'email',
        'whatsapp',
        'whatsapp_url',
        'location',
        'github_url',
        'instagram_url',
        'linkedin_url',
    ];
}