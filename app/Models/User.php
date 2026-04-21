<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function getAvatarUrl(): string
    {
        // Convert name to filename e.g. "Manny Paquiao" -> "manny-paquiao.png"
        $filename = strtolower(str_replace(' ', '-', $this->name)) . '.png';
        $path = public_path('images/avatars/' . $filename);

        if (file_exists($path)) {
            return asset('images/avatars/' . $filename);
        }

        // Fallback: DiceBear initials avatar
        return 'https://api.dicebear.com/7.x/initials/svg?seed=' . urlencode($this->name) . '&backgroundColor=ef4444&fontSize=40';
    }
}