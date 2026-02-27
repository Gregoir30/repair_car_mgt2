<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    /** @use HasFactory<\Database\Factories\ClientFactory> */
    use HasFactory;
    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'telephone',
        'adresse',
        'actif'
    ];

    // Accessor pour le nom complet (optionnel mais utile)
    public function getNomCompletAttribute()
    {
        return $this->prenom . ' ' . $this->nom;
    }
    // Relationship: a client has many vehicules
    public function vehicules()
    {
        return $this->hasMany(Vehicule::class);
    }

    // Relationship: a client has many reparations through vehicules
    public function reparations()
    {
        return $this->hasManyThrough(Reparation::class, Vehicule::class);
    }
}
