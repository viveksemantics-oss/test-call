<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CallRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'contact_id',
        'call_type',
        'call_start_time',
        'call_end_time',
        'call_duration',
        'status',
        'notes',
        'next_follow_up',
        'follow_up_reason'
    ];

    protected $casts = [
        'call_start_time' => 'datetime',
        'call_end_time' => 'datetime',
        'next_follow_up' => 'datetime'
    ];

    const STATUSES = [
        'pending' => 'Pending',
        'not_picked' => 'Not Picked Up',
        'picked' => 'Picked Up',
        'completed' => 'Completed',
        'voicemail' => 'Left Voicemail',
        'busy' => 'Busy',
        'no_answer' => 'No Answer',
        'callback_later' => 'Call Back Later'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }

    public function attachments()
    {
        return $this->hasMany(CallAttachment::class);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }

    public function scopePending($query)
    {
        return $query->whereIn('status', ['pending', 'callback_later']);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeDueForFollowUp($query)
    {
        return $query->whereNotNull('next_follow_up')
                    ->where('next_follow_up', '<=', now());
    }
}