<?php
// File: app/Models/User.php
namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'telefono',
        'sexo',
        'isGerente',
        'isConductor',
        'isPasajero',
        'isAdmin',
        'isActive',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'isGerente' => 'boolean',
        'isConductor' => 'boolean',
        'isPasajero' => 'boolean',
        'isAdmin' => 'boolean',
        'isActive' => 'boolean',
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

    public function gerente()
    {
        return $this->hasOne(Gerente::class, 'id');
    }

    public function pasajero()
    {
        return $this->hasOne(Pasajero::class, 'id');
    }

    public function conductor()
    {
        return $this->hasOne(Conductor::class, 'id');
    }
}
