<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Technicien extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'telephone',
        'specialite',
        'experience',
        'actif',
        'disponible',
        'competences',
        'note',
        'commentaires'
    ];

    protected $casts = [
        'actif' => 'boolean',
        'disponible' => 'boolean',
        'competences' => 'array',
        'note' => 'float'
    ];

    public function reparations()
    {
        return $this->hasMany(Reparation::class);
    }

    /**
     * Liste des spécialités disponibles
     */
    public static function specialites()
    {
        return [
            'mecanique' => 'Mécanique',
            'carrosserie' => 'Carrosserie',
            'peinture' => 'Peinture',
            'vitrerie' => 'Vitrerie',
            'mecanique_generale' => 'Mécanique générale',
            'pneumatique' => 'Pneumatique',
            'geometrie' => 'Géométrie',
            'controle_technique' => 'Contrôle technique',
            'multimarque' => 'Multimarque',
            'sav' => 'Service Après-Vente (SAV)',
            'autre' => 'Autre'
        ];
    }
    
    /**
     * Accesseur pour le nom de la spécialité
     */
    public function getSpecialiteNomAttribute()
    {
        $specialites = self::specialites();
        return $specialites[$this->specialite] ?? $this->specialite;
    }

    /**
     * Liste des compétences disponibles
     */
    public static function competencesList()
    {
        return [
            'diagnostic_ordinateur' => 'Diagnostic par ordinateur',
            'reparation_moteur' => 'Réparation moteur',
            'revision' => 'Révision générale',
            'vidange' => 'Vidange',
            'remplacement_filtres' => 'Remplacement filtres',
            'reparation_frein' => 'Réparation frein',
            'plaquettes_disques' => 'Plaquettes et disques',
            'amortisseurs' => 'Amortisseurs',
            'direction_assistee' => 'Direction assistée',
            'clim_recharge' => 'Climatisation recharge',
            'depannage_electrique' => 'Dépannage électrique',
            'batterie' => 'Batterie',
            'alternateur' => 'Alternateur',
            'demarreur' => 'Démarreur',
            'injection_entretien' => 'Entretien injection',
            'bougies' => 'Bougies',
            'pot_catalytique' => 'Pot catalytique',
            'carrosserie_reparation' => 'Réparation carrosserie',
            'peinture_retouche' => 'Peinture et retouche',
            'parebrise' => 'Pare-brise',
            'pneus' => 'Pneus',
            'equilibrage' => 'Équilibrage',
            'geometrie_reglage' => 'Réglage géométrie',
            'ct_controle' => 'Contrôle technique'
        ];
    }

    /**
     * Scope pour filtrer par spécialité
     */
    public function scopeBySpecialite($query, $specialite)
    {
        if ($specialite) {
            return $query->where('specialite', $specialite);
        }
        return $query;
    }

    /**
     * Scope pour les techniciens actifs
     */
    public function scopeActifs($query)
    {
        return $query->where('actif', true);
    }

    /**
     * Scope pour les techniciens disponibles
     */
    public function scopeDisponibles($query)
    {
        return $query->where('disponible', true)->where('actif', true);
    }

    public function competences()
    {
        return $this->belongsToMany(Competence::class, 'competence_technicien')
                    ->withPivot('niveau', 'annees_experience', 'commentaire')
                    ->withTimestamps();
    }
}