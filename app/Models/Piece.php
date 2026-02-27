<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Piece extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Les attributs qui sont mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nom',
        'reference',
        'description',
        'quantite',
        'prix',
        'categorie',
        'fournisseur',
        'stock_min',
        'localisation',
        'created_by',
        'updated_by'
    ];

    /**
     * Les attributs qui doivent être convertis.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'prix' => 'decimal:2',
        'quantite' => 'integer',
        'stock_min' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    /**
     * Les attributs par défaut.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'quantite' => 0,
        'prix' => 0.00,
        'stock_min' => 5,
        'categorie' => 'autre'
    ];

    /**
     * Les noms des colonnes pour les dates.
     *
     * @var array
     */
    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    /**
     * Relation avec l'utilisateur qui a créé la pièce.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relation avec l'utilisateur qui a modifié la pièce.
     */
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Scope pour les pièces avec stock faible.
     */
    public function scopeLowStock($query)
    {
        return $query->whereColumn('quantite', '<=', 'stock_min');
    }

    /**
     * Scope pour les pièces par catégorie.
     */
    public function scopeByCategory($query, $category)
    {
        return $query->where('categorie', $category);
    }

    /**
     * Scope pour les pièces avec stock disponible.
     */
    public function scopeInStock($query)
    {
        return $query->where('quantite', '>', 0);
    }

    /**
     * Scope pour les pièces épuisées.
     */
    public function scopeOutOfStock($query)
    {
        return $query->where('quantite', 0);
    }

    /**
     * Scope pour rechercher par nom ou référence.
     */
    public function scopeSearch($query, $search)
    {
        return $query->where('nom', 'LIKE', "%{$search}%")
                     ->orWhere('reference', 'LIKE', "%{$search}%")
                     ->orWhere('description', 'LIKE', "%{$search}%");
    }

    /**
     * Calcule la valeur totale du stock pour cette pièce.
     *
     * @return float
     */
    public function getValeurStockAttribute()
    {
        return $this->quantite * $this->prix;
    }

    /**
     * Vérifie si le stock est faible.
     *
     * @return bool
     */
    public function getStockFaibleAttribute()
    {
        return $this->quantite <= $this->stock_min;
    }

    /**
     * Vérifie si la pièce est en stock.
     *
     * @return bool
     */
    public function getEnStockAttribute()
    {
        return $this->quantite > 0;
    }

    /**
     * Vérifie si la pièce est épuisée.
     *
     * @return bool
     */
    public function getEpuiseAttribute()
    {
        return $this->quantite == 0;
    }

    /**
     * Retourne la classe CSS pour le statut du stock.
     *
     * @return string
     */
    public function getStockStatusClassAttribute()
    {
        if ($this->quantite == 0) {
            return 'danger';
        } elseif ($this->quantite <= $this->stock_min) {
            return 'warning';
        } else {
            return 'success';
        }
    }

    /**
     * Retourne le texte du statut du stock.
     *
     * @return string
     */
    public function getStockStatusTextAttribute()
    {
        if ($this->quantite == 0) {
            return 'Épuisé';
        } elseif ($this->quantite <= $this->stock_min) {
            return 'Stock faible';
        } else {
            return 'En stock';
        }
    }

    /**
     * Formate le prix avec le symbole euro.
     *
     * @return string
     */
    public function getPrixFormateAttribute()
    {
        return number_format($this->prix, 2) . ' FCFA';
    }

    /**
     * Formate la valeur du stock avec le symbole euro.
     *
     * @return string
     */
    public function getValeurStockFormateAttribute()
    {
        return number_format($this->valeur_stock, 2) . ' FCFA';
    }

    /**
     * Boot du modèle.
     */
    protected static function boot()
    {
        parent::boot();

        // Enregistrer l'utilisateur qui crée la pièce
        static::creating(function ($piece) {
            /** @var \Illuminate\Auth\AuthManager $auth */
            $auth = auth();
            if ($auth->check()) {
                $piece->created_by = $auth->id();
            }
        });
        
        static::updating(function ($piece) {
            /** @var \Illuminate\Auth\AuthManager $auth */
            $auth = auth();
            if ($auth->check()) {
                $piece->updated_by = $auth->id();
            }
        });
    }

    /**
     * Accesseur pour le nom avec majuscule.
     *
     * @param  string  $value
     * @return string
     */
    public function getNomAttribute($value)
    {
        return ucfirst($value);
    }

    /**
     * Mutateur pour le nom (enlève les espaces).
     *
     * @param  string  $value
     * @return void
     */
    public function setNomAttribute($value)
    {
        $this->attributes['nom'] = trim($value);
    }

    /**
     * Accesseur pour la description avec première lettre en majuscule.
     *
     * @param  string  $value
     * @return string
     */
    public function getDescriptionAttribute($value)
    {
        if ($value) {
            return ucfirst($value);
        }
        return $value;
    }

    /**
     * Accesseur pour la localisation.
     *
     * @param  string  $value
     * @return string
     */
    public function getLocalisationAttribute($value)
    {
        return $value ? strtoupper($value) : 'Non spécifiée';
    }

    /**
     * Liste des catégories disponibles.
     *
     * @return array
     */
    public static function categories()
    {
        return [
            'moteur' => 'Moteur',
            'freinage' => 'Freinage',
            'suspension' => 'Suspension',
            'transmission' => 'Transmission',
            'electrique' => 'Électrique',
            'carrosserie' => 'Carrosserie',
            'interieur' => 'Intérieur',
            'filtration' => 'Filtration',
            'refroidissement' => 'Refroidissement',
            'echappement' => 'Échappement',
            'autre' => 'Autre'
        ];
    }

    /**
     * Accesseur pour le nom de la catégorie.
     *
     * @return string
     */
    public function getCategorieNomAttribute()
    {
        $categories = self::categories();
        return $categories[$this->categorie] ?? 'Autre';
    }

    /**
     * Retourne un résumé des informations.
     *
     * @return array
     */
    public function toSummary()
    {
        return [
            'id' => $this->id,
            'nom' => $this->nom,
            'reference' => $this->reference,
            'quantite' => $this->quantite,
            'prix' => $this->prix_formate,
            'valeur_stock' => $this->valeur_stock_formate,
            'categorie' => $this->categorie_nom,
            'statut' => $this->stock_status_text,
            'statut_class' => $this->stock_status_class,
            'localisation' => $this->localisation,
            'fournisseur' => $this->fournisseur,
            'stock_min' => $this->stock_min
        ];
    }
}