<?php

namespace App;

use App\Models\BloodGroup;
use App\Models\Lga;
use App\Models\Nationality;
use App\Models\StaffRecord;
use App\Models\State;
use App\Models\StudentRecord;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'parent_name', 'username', 'email', 'phone', 'phone2', 'dob', 'gender', 'photo', 'address', 'bg_id', 'password', 'nal_id', 'state_id', 'lga_id', 'code', 'user_type', 'coins_balance', 'email_verified_at', 'last_login_at', 'is_active',
        'two_factor_enabled', 'two_factor_method', 'two_factor_secret', 'two_factor_recovery_codes', 'two_factor_confirmed_at',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'is_active' => 'boolean',
        'coins_balance' => 'integer',
        'two_factor_enabled' => 'boolean',
        'two_factor_confirmed_at' => 'datetime',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token', 'two_factor_secret', 'two_factor_recovery_codes',
    ];

    public function getPhotoAttribute($value)
    {
        if (empty($value)) {
            return asset('global_assets/images/user.png');
        }

        if (strpos($value, '/media/r2/') === 0) {
            return url($value);
        }

        // Legacy seeded URLs or localhost/127.0.0.1 paths resolve against current app origin cleanly
        if (strpos($value, 'http://') === 0 || strpos($value, 'https://') === 0 || strpos($value, 'data:') === 0) {
            if (strpos($value, '127.0.0.1') !== false || strpos($value, 'localhost') !== false) {
                $relative = ltrim((string) parse_url($value, PHP_URL_PATH), '/');
                if ($relative && file_exists(public_path($relative))) {
                    return asset($relative);
                }
                return asset('global_assets/images/user.png');
            }
            return $value;
        }

        $relative = ltrim($value, '/');
        if (!file_exists(public_path($relative))) {
            return asset('global_assets/images/user.png');
        }
        return asset($relative);
    }

    public function student_record()
    {
        return $this->hasOne(StudentRecord::class);
    }

    public function lga()
    {
        return $this->belongsTo(Lga::class);
    }

    public function state()
    {
        return $this->belongsTo(State::class);
    }

    public function nationality()
    {
        return $this->belongsTo(Nationality::class, 'nal_id');
    }

    public function blood_group()
    {
        return $this->belongsTo(BloodGroup::class, 'bg_id');
    }

    public function staff()
    {
        return $this->hasMany(StaffRecord::class);
    }

    public function coin_transactions()
    {
        return $this->hasMany(\App\Models\CoinTransaction::class);
    }

    public function zikr_logs()
    {
        return $this->hasMany(\App\Models\ZikrLog::class);
    }

    public function enrollments()
    {
        return $this->hasMany(\App\Models\Enrollment::class, 'student_id');
    }

    public function getAvatarInitialsAttribute()
    {
        $words = preg_split('/\s+/', trim($this->name));
        $initials = '';
        foreach (array_slice($words, 0, 2) as $w) {
            if (!empty($w)) {
                $initials .= strtoupper(substr($w, 0, 1));
            }
        }
        return $initials ?: 'AL';
    }
}
