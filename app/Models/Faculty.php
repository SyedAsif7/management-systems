<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Faculty extends Model
{
    protected $table = 'faculties';

    protected $fillable = [
        'name',
        'slug',
        'designation',
        'department',
        'credentials',
        'experience',
        'languages',
        'cohort',
        'specialization',
        'biography',
        'responsibilities',
        'photo',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    /**
     * Relationship to courses
     */
    public function courses()
    {
        return $this->belongsToMany(MyClass::class, 'course_faculty', 'faculty_id', 'course_id')
            ->withPivot('role_title', 'order')
            ->withTimestamps()
            ->orderBy('order');
    }

    /**
     * Get initials for medallion avatar
     */
    public function getInitialsAttribute()
    {
        $clean = preg_replace('/^(ustadha|ustadh|qari|sheikh|dr\.|maulana)\s+/i', '', trim($this->name));
        $words = explode(' ', $clean);
        if (count($words) >= 2) {
            return strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
        }
        return strtoupper(substr($clean, 0, 2));
    }

    /**
     * Get parsed responsibilities array
     */
    public function getResponsibilitiesListAttribute()
    {
        if (empty($this->responsibilities)) {
            return [];
        }
        $lines = preg_split('/\r\n|\r|\n/', $this->responsibilities);
        return array_values(array_filter(array_map('trim', $lines)));
    }

    /**
     * Get avatar image URL
     */
    public function getPhotoUrlAttribute()
    {
        if ($this->photo && file_exists(public_path($this->photo))) {
            return asset($this->photo);
        }
        if ($this->photo && (str_starts_with($this->photo, 'http://') || str_starts_with($this->photo, 'https://'))) {
            return $this->photo;
        }
        return asset('assets/images/faculty/' . $this->slug . '.png');
    }
}
