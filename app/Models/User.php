<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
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
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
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

    /**
     * Get the items that belong to the user.
     */
    public function items(): HasMany
    {
        return $this->hasMany(Item::class);
    }

    /**
     * Get the item histories that belong to the user.
     */
    public function itemHistories(): HasMany
    {
        return $this->hasMany(ItemHistory::class);
    }

    /**
     * Check if the user is an admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if the user is a petugas.
     */
    public function isPetugas(): bool
    {
        return $this->role === 'petugas';
    }

    /**
     * Check if the user is a ketua_rt.
     */
    public function isKetuaRt(): bool
    {
        return $this->role === 'ketua_rt';
    }

    /**
     * Check if the user can create items.
     */
    public function canCreateItem(): bool
    {
        return in_array($this->role, ['petugas', 'admin']);
    }

    /**
     * Check if the user can update items.
     */
    public function canUpdateItem(): bool
    {
        return in_array($this->role, ['petugas', 'admin']);
    }

    /**
     * Check if the user can delete items.
     */
    public function canDeleteItem(): bool
    {
        return in_array($this->role, ['petugas', 'admin']);
    }

    /**
     * Check if the user can manage backups.
     */
    public function canManageBackup(): bool
    {
        return $this->role === 'admin';
    }
}
