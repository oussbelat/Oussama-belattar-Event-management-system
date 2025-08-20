<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventParticipation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'event_id',
        'type',
        'amount_paid',
        'status',
        'participated_at',
    ];

    protected $casts = [
        'participated_at' => 'datetime',
        'amount_paid' => 'decimal:2',
    ];

   
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function isPaid(): bool
    {
        return $this->type === 'paid' && $this->status === 'paid';
    }

    public function isFree(): bool
    {
        return $this->type === 'free';
    }
}
