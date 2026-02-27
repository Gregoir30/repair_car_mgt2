<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Competence extends Model
{
    /** @use HasFactory<\Database\Factories\CompetenceFactory> */
    use HasFactory;
     protected $fillable = [
        'code',
        'nom',
        'categorie',
        'description',
        'ordre',
        'active',
    ];

      public function techniciens()
    {
        return $this->belongsToMany(Technicien::class, 'competence_technicien')
                    ->withPivot('niveau', 'annees_experience', 'commentaire')
                    ->withTimestamps();
    }
}
