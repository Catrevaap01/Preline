<?php

namespace App\Models;

use App\Contracts\CodigoGerador;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

use App\Traits\Gerador;

class User extends Authenticatable implements CodigoGerador
{
    use HasApiTokens, HasFactory, Notifiable, Gerador;

    protected $table = 'conta_usuario';
    protected $primaryKey = 'id_usuario';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'codigo_usuario',
        'nome',
        'n_bi',
        'email',
        'status',
        'password',
        'imagem_perfil',
        'tipo_usuario',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function notificacoes(){
        return $this->hasMany(Notificacao::class, 'id_usuario');
    }

    public function favoritos(){
        return $this->hasMany(Favorito::class, 'id_usuario');
    }

    public function admins(){
        return $this->belongsTo(Admin::class, 'id_usuario');
    }
}
