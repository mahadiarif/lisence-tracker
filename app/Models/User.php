<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'mother_business_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the mother business that owns the user.
     */
    public function motherBusiness()
    {
        return $this->belongsTo(MotherBusiness::class);
    }

    // Role checks
    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function isBusinessAdmin(): bool
    {
        return $this->role === 'business_admin';
    }

    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }

    /**
     * Verify if the user has access to a specific child business
     */
    public function canAccessBusiness($business): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        if ($business instanceof Business) {
            return $business->mother_business_id === $this->mother_business_id;
        }

        // It is an ID
        $businessModel = Business::find($business);
        return $businessModel && $businessModel->mother_business_id === $this->mother_business_id;
    }
}
