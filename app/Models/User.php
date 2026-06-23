<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * L-khana li n9dro n3mrohom (Mass Assignment)
     */
    protected $fillable = [
        'name',
        'username', // Zid hada
        'email',
        'password',
        'role',      // Zid hada
        'is_active',  // Zid hada
    ];

    /**
     * L-attributes li maybanouch mli n-convertiw l-model l-Array aw JSON
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * L-cast dyal l-data (T7wil l-anwa3)
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean', // Zid hada bach tb9a t-traita k boolean machi 0/1
        ];
    }

    // --- L-khidma li zdti nti ---

    /**
     * L-3alaqa m3a l-members
     */
    public function members(): HasMany
    {
        return $this->hasMany(Member::class, 'created_by');
    }

    /**
     * Check wach l-user hwa l-Owner
     */
    public function isOwner(): bool 
    { 
        return $this->role === 'owner'; 
    }

    /**
     * Check wach l-user hwa Staff
     */
    public function isStaff(): bool 
    { 
        return $this->role === 'staff'; 
    }
}