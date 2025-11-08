<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FileRecord extends Model
{
    protected $fillable = [
        'unique_key',
        'product_title',
        'product_description',
        'style',
        'main_color',
        'size',
        'color_name',
        'piece_price',
    ];
}
