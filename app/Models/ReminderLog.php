<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReminderLog extends Model
{
    use HasFactory;

    protected $table = 'reminder_logs';

    protected $fillable = [
        'document_id',
        'user_id',
        'reminder_type',
        'sent_at',
        'status',
    ];

    public function document()
    {
        return $this->belongsTo(BusinessDocument::class, 'document_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
