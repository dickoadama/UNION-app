<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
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
        'nom',
        'prenom',
        'email',
        'password',
        'telephone',
        'date_naissance',
        'adresse',
        'ville',
        'code_postal',
        'fonction',
        'association_id',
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
        'date_naissance' => 'date',
    ];

    public function association()
    {
        return $this->belongsTo(Association::class);
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }

    // Vérifier si l'utilisateur a un rôle spécifique
    public function hasRole($role)
    {
        if (is_string($role)) {
            return $this->roles->contains('nom', $role);
        }

        return !! $role->intersect($this->roles)->count();
    }

    // Vérifier si l'utilisateur est un super admin
    public function isSuperAdmin()
    {
        return $this->hasRole('super_admin');
    }

    // Vérifier si l'utilisateur est un administrateur (y compris super admin)
    public function isAdmin()
    {
        return $this->hasRole('super_admin') || $this->hasRole('admin');
    }

    // Vérifier si l'utilisateur est un administrateur standard (pas super admin)
    public function isStandardAdmin()
    {
        return $this->hasRole('admin') && !$this->hasRole('super_admin');
    }
    
    // Relations avec les nouvelles entités
    public function missions()
    {
        return $this->hasMany(Mission::class);
    }
    
    public function cotisations()
    {
        return $this->hasMany(Cotisation::class);
    }
    
    public function activites()
    {
        return $this->hasMany(Activite::class);
    }
}