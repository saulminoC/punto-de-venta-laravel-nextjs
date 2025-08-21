<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Le decimos a Eloquent que esta tabla ahora se llama 'usuarios'.
     */
    protected $table = 'usuarios';

    /**
     * Los atributos que se pueden asignar masivamente.
     * Actualizamos 'name' por 'nombre' y 'password' por 'contrasena'.
     */
    protected $fillable = [
        'nombre',
        'email',
        'contrasena',
        'rol',
    ];

    /**
     * Los atributos que deben ocultarse en las serializaciones.
     * Actualizamos 'password' por 'contrasena'.
     */
    protected $hidden = [
        'contrasena',
        'remember_token',
    ];

    /**
     * Los atributos que deben ser casteados.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Este método es CLAVE.
     * Le dice al sistema de autenticación de Laravel que la contraseña
     * ahora está en la columna 'contrasena'.
     */
    public function getAuthPassword()
    {
        return $this->contrasena;
    }
}