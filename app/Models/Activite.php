<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activite extends Model
{
    use HasFactory;
    
    protected $table = 'user_activites';
    
    protected $fillable = [
        'user_id',
        'titre',
        'description',
        'date_activite',
        'lieu',
        'statut'
    ];
    
    protected $casts = [
        'date_activite' => 'datetime'
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
