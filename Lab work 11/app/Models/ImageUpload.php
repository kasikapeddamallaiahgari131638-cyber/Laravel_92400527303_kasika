<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImageUpload extends Model
{
    protected $fillable = [
        'original_name',
        'path',
        'status',
        'mime_type',
        'file_size',
        'width',
        'height',
        'error_message',
    ];
}
