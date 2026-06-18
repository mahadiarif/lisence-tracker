<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class BusinessDocument extends Model
{
    use HasFactory;

    protected $table = 'business_documents';

    protected $fillable = [
        'business_id',
        'document_type_id',
        'title',
        'document_number',
        'issue_date',
        'renewal_date',
        'expiry_date',
        'file_path',
        'notes',
        'status',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'renewal_date' => 'date',
        'expiry_date' => 'date',
    ];

    /**
     * Automatically update the status based on expiry date during saving
     */
    protected static function booted()
    {
        static::saving(function ($document) {
            $document->status = $document->calculated_status;
        });
    }

    /**
     * Get the dynamic status based on expiry date
     */
    public function getCalculatedStatusAttribute(): string
    {
        $today = Carbon::today();
        $expiry = Carbon::parse($this->expiry_date)->startOfDay();

        if ($expiry->isBefore($today)) {
            return 'expired';
        }

        if ($today->diffInDays($expiry, false) <= 30) {
            return 'expiring_soon';
        }

        return 'active';
    }

    public function business()
    {
        return $this->belongsTo(Business::class, 'business_id');
    }

    public function documentType()
    {
        return $this->belongsTo(DocumentType::class, 'document_type_id');
    }

    public function reminderLogs()
    {
        return $this->hasMany(ReminderLog::class, 'document_id');
    }
}
