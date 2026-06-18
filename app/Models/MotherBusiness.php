<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MotherBusiness extends Model
{
    use HasFactory;

    protected $table = 'mother_businesses';

    protected $fillable = [
        'name',
        'registration_number',
        'business_type',
        'owner_name',
        'contact_person',
        'email',
        'phone',
        'address',
        'status',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function childBusinesses()
    {
        return $this->hasMany(Business::class, 'mother_business_id');
    }
}
