<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Book extends Model
{
    use SoftDeletes;
    protected $fillable = [
    'genre_id',
    'title',
    'description',
    'penerbit',
    'penulis',
    'tahun',
    'image'
];


}
