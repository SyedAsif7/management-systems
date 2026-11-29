<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestSeries extends Model
{
    use HasFactory;

    protected $table = 'test_series';

    protected $fillable = [
        'title',
        'slug',
        'category',
        'description',
        'total_tests',
        'duration_minutes',
        'price',
        'mrp',
        'thumbnail',
        'is_active',
    ];

    protected $casts = [
        'price' => 'float',
        'mrp' => 'float',
        'is_active' => 'boolean',
        'total_tests' => 'integer',
        'duration_minutes' => 'integer',
    ];
}
