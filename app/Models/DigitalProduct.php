<?php

namespace App\Models;

use App\User;
use Illuminate\Database\Eloquent\Model;

class DigitalProduct extends Model
{
    const PRODUCT_TYPES = [
        'document' => 'Document',
        'video' => 'Video',
        'image' => 'Image',
        'physical_goods' => 'Physical Goods',
        'text' => 'Text / Notes',
        'link' => 'Protected Link',
    ];

    protected $fillable = [
        'name',
        'slug',
        'description',
        'category',
        'product_type',
        'product_label',
        'coin_price',
        'price',
        'file_path',
        'file_name',
        'file_size',
        'external_url',
        'text_content',
        'stock_quantity',
        'image',
        'created_by',
        'is_active',
    ];

    protected $casts = [
        'coin_price' => 'integer',
        'price' => 'decimal:2',
        'file_size' => 'integer',
        'stock_quantity' => 'integer',
        'is_active' => 'boolean',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function purchases()
    {
        return $this->hasMany(DigitalProductPurchase::class, 'digital_product_id');
    }

    public function getFormattedFileSizeAttribute()
    {
        $bytes = (int) ($this->file_size ?? 0);
        if ($bytes <= 0) {
            return 'PDF';
        }
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1) . ' MB';
        }
        return max(1, (int) round($bytes / 1024)) . ' KB';
    }
}
