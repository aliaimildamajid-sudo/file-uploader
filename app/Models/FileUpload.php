<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FileUpload extends Model
{
    use HasFactory;

    // Allow mass assignment
    protected $fillable = [
        'filename',
        'filepath',
        'status',  // if you are also storing status
    ];
}
