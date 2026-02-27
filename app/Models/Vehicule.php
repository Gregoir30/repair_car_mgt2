<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Client;

class Vehicule extends Model
{
    use HasFactory;
    protected $fillable = [
        'immatriculation',
        'marque',
        'modele',
        'annee',
        'numero_chassis',
        'puissance_fiscale',
        'type_vehicule',
        'client_id',
        'couleur',
        'année',
        'kilometrage',
        'carrosserie',
        'energie',
        'date_mise_en_circulation',
        'date_dernier_ct',
        'observations',
        'boite'
    ];


    public function client()
    {
        return $this->belongsTo(Client::class);
    }


    public function reparations()
    {
        return $this->hasMany(Reparation::class);
    }
}