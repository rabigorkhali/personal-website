<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiVideo extends Model
{
    protected $fillable = [
        'user_id',
        'genre',
        'topic',
        'custom_script',
        'title',
        'description',
        'tags',
        'format',
        'privacy',
        'auto_upload',
        'status',
        'progress_message',
        'video_path',
        'youtube_video_id',
        'youtube_url',
        'error_message',
    ];

    protected $casts = [
        'tags' => 'array',
        'auto_upload' => 'boolean',
    ];
}
