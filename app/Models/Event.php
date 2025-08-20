<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'event_time',
        'place',
        'image',
        'price',
        'status',
        'user_id',
    ];

    protected $casts = [
        'event_time' => 'datetime',
    ];

   
    public function user()
    {
        return $this->belongsTo(User::class);
    }



   
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

   
    public function scopePending($query)
    {
        return $query->where('status', 'under_review');
    }

    
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function participations()
    {
        return $this->hasMany(EventParticipation::class);
    }

    public function participants()
    {
        return $this->belongsToMany(User::class, 'event_participations')
                    ->withPivot('type', 'amount_paid', 'status', 'participated_at')
                    ->withTimestamps();
    }

    public function hasParticipant($userId): bool
    {
        return $this->participations()->where('user_id', $userId)->exists();
    }
}

