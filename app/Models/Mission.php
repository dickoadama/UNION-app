<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mission extends Model
{
    use HasFactory;
    
    protected $table = 'user_missions';
    
    protected $fillable = [
        'user_id',
        'titre',
        'description',
        'date_debut',
        'date_fin',
        'statut'
    ];
    
    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date'
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
