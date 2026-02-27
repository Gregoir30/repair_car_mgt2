<?php

namespace Database\Seeders;

use App\Models\Technicien;
use Illuminate\Database\Seeder;

class TechnicienSeeder extends Seeder
{
    public function run(): void
    {
        $techniciens = [
            [
                'nom' => 'Martin',
                'prenom' => 'Pierre',
                'email' => 'pierre.martin@garage.com',
                'telephone' => '0612345678',
                'specialite' => 'moteur',
                'experience' => 15,
                'actif' => true,
                'disponible' => true,
                'competences' => json_encode(['reparation_moteur', 'vidange', 'filtres', 'distribution']),
                'note' => 4.5,
                'commentaires' => 'Expert en moteurs essence et diesel',
            ],
            [
                'nom' => 'Dubois',
                'prenom' => 'Sophie',
                'email' => 'sophie.dubois@garage.com',
                'telephone' => '0623456789',
                'specialite' => 'electricite_auto',
                'experience' => 8,
                'actif' => true,
                'disponible' => true,
                'competences' => json_encode(['diagnostic_electrique', 'batterie', 'alternateur', 'demarreur']),
                'note' => 4.2,
                'commentaires' => 'Spécialiste électricité automobile',
            ],
            [
                'nom' => 'Leroy',
                'prenom' => 'Thomas',
                'email' => 'thomas.leroy@garage.com',
                'telephone' => '0634567890',
                'specialite' => 'freinage',
                'experience' => 12,
                'actif' => true,
                'disponible' => false,
                'competences' => json_encode(['frein_disques', 'frein_plaquettes', 'liquide_frein', 'abs']),
                'note' => 4.8,
                'commentaires' => 'Expert en systèmes de freinage',
            ],
            [
                'nom' => 'Moreau',
                'prenom' => 'Marie',
                'email' => 'marie.moreau@garage.com',
                'telephone' => '0645678901',
                'specialite' => 'climatisation',
                'experience' => 6,
                'actif' => true,
                'disponible' => true,
                'competences' => json_encode(['clim_recharge', 'clim_reparation', 'chauffage']),
                'note' => 4.0,
                'commentaires' => 'Spécialiste climatisation automobile',
            ],
            [
                'nom' => 'Petit',
                'prenom' => 'Luc',
                'email' => 'luc.petit@garage.com',
                'telephone' => '0656789012',
                'specialite' => 'carrosserie',
                'experience' => 20,
                'actif' => true,
                'disponible' => true,
                'competences' => json_encode(['carrosserie_reparation', 'peinture_retouche', 'peinture_complete']),
                'note' => 4.7,
                'commentaires' => 'Carrossier expérimenté',
            ],
        ];
        
        foreach ($techniciens as $technicien) {
            Technicien::create($technicien);
        }
    }
}