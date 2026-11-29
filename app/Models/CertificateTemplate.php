<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CertificateTemplate extends Model
{
    use HasFactory;

    protected $table = 'certificate_templates';

    protected $fillable = [
        'name',
        'code',
        'preview_img',
        'is_default',
        'border_color',
        'bg_color',
        'accent_color',
    ];

    protected $casts = [
        'is_default' => 'boolean',
    ];
}
