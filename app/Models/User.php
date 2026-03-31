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
        'role' // 👈 IMPORTANTE AGREGAR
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

    // ✅ SOLO ESTO VA AQUÍ
    public function isAdmin()
    {
        return $this->role === 'admin';
    } 

    public function reservas()
    {
    return $this->hasMany(\App\Models\Reserva::class);
    }   

    // 📚 Un usuario tiene muchos préstamos
    public function prestamos()
    {
    return $this->hasMany(\App\Models\Prestamo::class);
    }

}