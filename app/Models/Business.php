<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Business extends Model
{
    use HasFactory;

    protected $table = 'businesses';

    protected $fillable = [
        'mother_business_id',
        'name',
        'branch_name',
        'registration_number',
        'trade_license_number',
        'contact_person',
        'phone',
        'email',
        'address',
        'status',
    ];

    public function motherBusiness()
    {
        return $this->belongsTo(MotherBusiness::class, 'mother_business_id');
    }

    public function documents()
    {
        return $this->hasMany(BusinessDocument::class, 'business_id');
    }
}
