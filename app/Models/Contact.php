<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'phone_number',
        'email',
        'company',
        'designation',
        'address',
        'lead_source',
        'priority',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function callRecords()
    {
        return $this->hasMany(CallRecord::class);
    }

    public function latestCall()
    {
        return $this->hasOne(CallRecord::class)->latestOfMany();
    }

    public function getLastCallAttribute()
    {
        return $this->callRecords()->latest()->first();
    }

    public function getTotalCallsCountAttribute()
    {
        return $this->callRecords()->count();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeWithPendingCalls($query)
    {
        return $query->whereHas('callRecords', function ($q) {
            $q->where('status', 'pending')
              ->orWhere('status', 'callback_later');
        });
    }
}