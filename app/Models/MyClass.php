<?php

namespace App\Models;

use Eloquent;
use Illuminate\Support\Str;

class MyClass extends Eloquent
{
    protected $fillable = [
        'name',
        'slug',
        'class_type_id',
        'subtitle',
        'thumbnail_url',
        'duration_label',
        'fee_type',
        'mrp_price',
        'selling_price',
        'class_days',
        'gender_eligibility',
        'refund_threshold_percentage',
        'overview',
        'syllabus',
        'is_published',
        'has_marksheet',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'has_marksheet' => 'boolean',
        'mrp_price' => 'float',
        'selling_price' => 'float',
        'refund_threshold_percentage' => 'integer',
    ];

    public static function boot()
    {
        parent::boot();

        static::creating(function ($course) {
            if (empty($course->slug)) {
                $course->slug = Str::slug($course->name);
            }
        });
    }

    public function sections()
    {
        return $this->hasMany(Section::class);
    }

    public function section()
    {
        return $this->hasMany(Section::class);
    }

    public function category()
    {
        return $this->belongsTo(ClassType::class, 'class_type_id');
    }

    public function class_type()
    {
        return $this->belongsTo(ClassType::class, 'class_type_id');
    }

    public function student_record()
    {
        return $this->hasMany(StudentRecord::class);
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class, 'my_class_id');
    }

    public function faculties()
    {
        return $this->belongsToMany(Faculty::class, 'course_faculty', 'course_id', 'faculty_id')
            ->withPivot('role_title', 'order')
            ->withTimestamps()
            ->orderBy('order');
    }

    public function getSlugAttribute($value)
    {
        return $value ?: Str::slug($this->name ?: 'course-' . $this->id);
    }

    /**
     * Parse duration_label (e.g., "6 Months", "2 Years", "3 Days") into approximate months.
     */
    public function durationMonths(): int
    {
        $raw = strtolower(trim((string) $this->duration_label));
        if ($raw === '') {
            return 0;
        }

        if (preg_match('/(\d+(?:\.\d+)?)\s*(?:year|years|yr|yrs)/i', $raw, $m)) {
            return (int) round(((float) $m[1]) * 12);
        }
        if (preg_match('/(\d+(?:\.\d+)?)\s*(?:month|months|mo|mos)/i', $raw, $m)) {
            return (int) floor((float) $m[1]);
        }
        if (preg_match('/(\d+(?:\.\d+)?)\s*(?:week|weeks|wk|wks)/i', $raw, $m)) {
            return (int) floor(((float) $m[1]) / 4.33);
        }
        if (preg_match('/(\d+(?:\.\d+)?)\s*(?:day|days)/i', $raw, $m)) {
            return (int) floor(((float) $m[1]) / 30);
        }

        return 0;
    }

    /**
     * Courses must be at least 6 months long to issue Result Card & Report Card.
     */
    public function hasMinimumSixMonthDuration(): bool
    {
        return $this->durationMonths() >= 6;
    }

    /**
     * True only when both course duration >= 6 months and academic cards toggle is enabled.
     */
    public function isAcademicCardsEnabled(): bool
    {
        return (bool) $this->has_marksheet && $this->hasMinimumSixMonthDuration();
    }

    public function getFormattedPriceAttribute()
    {
        if ($this->fee_type === 'free' || $this->selling_price == 0) {
            return 'FREE';
        }
        return '₹' . number_format($this->selling_price, 0);
    }

    public function getEffectiveMrpAttribute()
    {
        if ($this->mrp_price && $this->mrp_price > $this->selling_price) {
            return $this->mrp_price;
        }
        if ($this->selling_price == 99) return 199;
        if ($this->selling_price == 30) return 190;
        if ($this->selling_price == 0) return 499;
        return round($this->selling_price * 1.5);
    }

    public function getDiscountPercentageAttribute()
    {
        if ($this->fee_type === 'free' || $this->selling_price == 0) {
            return 100;
        }
        $mrp = $this->effective_mrp;
        if ($mrp > $this->selling_price && $mrp > 0) {
            return round((($mrp - $this->selling_price) / $mrp) * 100);
        }
        return 0;
    }

    public function getParsedSyllabusAttribute()
    {
        if (empty($this->syllabus)) {
            return [];
        }
        $decoded = json_decode($this->syllabus, true);
        return is_array($decoded) ? $decoded : ['Overview' => $this->syllabus];
    }
}
