<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Association extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'description',
        'adresse',
        'ville',
        'code_postal',
        'telephone',
        'email',
        'date_creation',
        'numero_siret',
        'site_web',
        'statut_juridique',
        'nombre_membres'
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
