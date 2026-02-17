<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'date_of_birth',
        'place_of_birth',
        'current_address',
        'marital_status',
        'gender',
        'headline',
        'status',
        'location',
        'bio',
        'email',
        'phone',
        'photo_url',
        'logo_url',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
        ];
    }

    public function socialLinks(): HasMany
    {
        return $this->hasMany(SocialLink::class)->orderBy('sort_order');
    }

    public function experiences(): HasMany
    {
        return $this->hasMany(Experience::class)->latest('start_date');
    }

    public function educations(): HasMany
    {
        return $this->hasMany(Education::class)->latest('start_date');
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class)->latest('created_at');
    }

    public function achievements(): HasMany
    {
        return $this->hasMany(Achievement::class)->orderBy('sort_order')->latest('achieved_at');
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class)->orderByDesc('issued_at')->orderBy('sort_order');
    }
}
