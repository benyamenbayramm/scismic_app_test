<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Posting extends Model
{
    /** @use HasFactory<\Database\Factories\PostingFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'company',
        'location',
        'type',
        'salary_min',
        'salary_max',
        'description',
        'is_active',
    ];
}
