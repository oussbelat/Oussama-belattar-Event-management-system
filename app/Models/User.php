<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * 
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * 
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * ATB CAST
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

 
    public function events()
    {
        return $this->hasMany(Event::class);
    }

   
    public function messages()
    {
        return $this->hasMany(Message::class);
    }

   
    public function participations()
    {
        return $this->hasMany(EventParticipation::class);
    }

   
    public function participatedEvents()
    {
        return $this->belongsToMany(Event::class, 'event_participations')
                    ->withPivot('type', 'amount_paid', 'status', 'participated_at')
                    ->withTimestamps();
    }

   
    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

   
    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    
    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

   
    public function isOrganisateur(): bool
    {
        return $this->hasRole('organisateur');
    }

   
    public function isUtilisateur(): bool
    {
        return $this->hasRole('utilisateur');
    }
}
