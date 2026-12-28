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
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'codevendeur',
            'allow_multi_session', // ✅ AJOUT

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


    public function permissions()
{
    return $this->belongsToMany(Permission::class);
}

/** Clés d'autorisation de l'utilisateur (chargées une seule fois par requête). */
public function permissionKeys()
{
    if (!isset($this->permKeysCache)) {
        $this->permKeysCache = $this->permissions()->pluck('key')->all();
    }
    return $this->permKeysCache;
}

/** Le rôle « master » a tous les droits ; les autres ont exactement les autorisations cochées sur /users. */
public function hasPermission($key)
{
    if ($this->role === 'master') return true;
    return in_array($key, $this->permissionKeys(), true);
}

public function isMaster() { return $this->role === 'master'; }

/** Peut gérer les comptes (page /users). */
public function canManageUsers() { return in_array($this->role, (array) config('permissions.manage_roles', ['admin', 'master']), true); }

private $permKeysCache;

}
