<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentType extends Model
{
    use HasFactory;

    protected $table = 'document_types';

    protected $fillable = [
        'name',
    ];

    public function documents()
    {
        return $this->hasMany(BusinessDocument::class, 'document_type_id');
    }
}
