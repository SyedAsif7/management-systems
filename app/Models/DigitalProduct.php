<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DigitalProduct extends Model
{
    use HasFactory;

    protected $table = 'digital_products';

    protected $fillable = [
        'name',
        'slug',
        'type',
        'category',
        'description',
        'price',
        'mrp',
        'thumbnail',
        'file_path',
        'file_size',
        'sales_count',
        'downloads_count',
        'is_active',
    ];

    protected $casts = [
        'price' => 'float',
        'mrp' => 'float',
        'is_active' => 'boolean',
    ];

    public function orders()
    {
        return $this->hasMany(DigitalOrder::class, 'digital_product_id');
    }
}
