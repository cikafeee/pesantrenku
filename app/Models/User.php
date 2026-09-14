<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Musyrif;
use App\Models\Muhafizh;

#[Fillable([
    'name',
    'email',
    'password',
    'role',
    'status',
    'musyrif_id',
    'muhafizh_id',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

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

    public function musyrif()
    {
        return $this->belongsTo(Musyrif::class, 'musyrif_id', 'id_musyrif');
    }

    public function muhafizh()
    {
        return $this->belongsTo(Muhafizh::class, 'muhafizh_id', 'id_muhafizh');
    }
}
