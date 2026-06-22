<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CallAttachment extends Model
{
    use HasFactory;

    protected $fillable = [
        'call_record_id',
        'file_name',
        'file_path',
        'file_type'
    ];

    public function callRecord()
    {
        return $this->belongsTo(CallRecord::class);
    }
}