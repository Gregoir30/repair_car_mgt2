<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reparation extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehicule_id',
        'technicien_id',
        'piece_id',
        'date',
        'duree_main_oeuvre',
        'cout_main_oeuvre',
        'cout_total',
        'statut',
        'objet_reparation',
    ];

    public const STATUTS = [
        'en_attente',
        'en_cours',
        'termine',
        'annule',
    ];

    protected static function booted()
    {
        static::creating(function ($reparation) {
            $reparation->statut ??= 'en_attente';
            $reparation->date ??= now()->toDateString();
        });
    }

    public function vehicule()
    {
        return $this->belongsTo(Vehicule::class);
    }

    public function technicien() {
        return $this->belongsTo(Technicien::class);
    }

    public function piece() {
        return $this->belongsTo(Piece::class);
    }

    public function calculerCoutTotal(): float
    {
        return ($this->piece?->prix ?? 0)
             + ($this->cout_main_oeuvre ?? 0);
    }
}