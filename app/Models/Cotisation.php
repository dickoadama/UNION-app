<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cotisation extends Model
{
    use HasFactory;
    
    protected $table = 'user_cotisations';
    
    protected $fillable = [
        'user_id',
        'montant',
        'date_echeance',
        'date_paiement',
        'statut',
        'methode_paiement'
    ];
    
    protected $casts = [
        'montant' => 'decimal:2',
        'date_echeance' => 'date',
        'date_paiement' => 'date'
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
