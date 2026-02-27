<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CompetenceSeeder extends Seeder
{
    public function run(): void
    {
        $competences = [
            // Diagnostic
            ['code' => 'diagnostic_ordinateur', 'nom' => 'Diagnostic par ordinateur', 'categorie' => 'diagnostic'],
            ['code' => 'diagnostic_mecanique', 'nom' => 'Diagnostic mécanique', 'categorie' => 'diagnostic'],
            ['code' => 'diagnostic_electrique', 'nom' => 'Diagnostic électrique', 'categorie' => 'diagnostic'],
            
            // Moteur
            ['code' => 'reparation_moteur', 'nom' => 'Réparation moteur', 'categorie' => 'moteur'],
            ['code' => 'revision_moteur', 'nom' => 'Révision moteur', 'categorie' => 'moteur'],
            ['code' => 'vidange', 'nom' => 'Vidange', 'categorie' => 'moteur'],
            ['code' => 'filtres', 'nom' => 'Remplacement filtres', 'categorie' => 'moteur'],
            ['code' => 'distribution', 'nom' => 'Distribution', 'categorie' => 'moteur'],
            ['code' => 'suralimentation', 'nom' => 'Suralimentation', 'categorie' => 'moteur'],
            
            // Transmission
            ['code' => 'embrayage', 'nom' => 'Embrayage', 'categorie' => 'transmission'],
            ['code' => 'boite_vitesse', 'nom' => 'Boîte de vitesse', 'categorie' => 'transmission'],
            ['code' => 'transmission_intégrale', 'nom' => 'Transmission intégrale', 'categorie' => 'transmission'],
            ['code' => 'cardan', 'nom' => 'Cardan', 'categorie' => 'transmission'],
            
            // Freinage
            ['code' => 'frein_disques', 'nom' => 'Disques de frein', 'categorie' => 'freinage'],
            ['code' => 'frein_plaquettes', 'nom' => 'Plaquettes de frein', 'categorie' => 'freinage'],
            ['code' => 'frein_tambours', 'nom' => 'Tambours de frein', 'categorie' => 'freinage'],
            ['code' => 'liquide_frein', 'nom' => 'Liquide de frein', 'categorie' => 'freinage'],
            ['code' => 'frein_urgence', 'nom' => 'Frein de secours', 'categorie' => 'freinage'],
            ['code' => 'abs', 'nom' => 'Système ABS', 'categorie' => 'freinage'],
            ['code' => 'esp', 'nom' => 'ESP/Stabilité', 'categorie' => 'freinage'],
            
            // Suspension & Direction
            ['code' => 'amortisseurs', 'nom' => 'Amortisseurs', 'categorie' => 'suspension'],
            ['code' => 'rotules', 'nom' => 'Rotules de direction', 'categorie' => 'direction'],
            ['code' => 'biellettes', 'nom' => 'Biellettes de direction', 'categorie' => 'direction'],
            ['code' => 'cremaillere', 'nom' => 'Crémaillère de direction', 'categorie' => 'direction'],
            ['code' => 'direction_assistee', 'nom' => 'Direction assistée', 'categorie' => 'direction'],
            ['code' => 'roulements', 'nom' => 'Roulements', 'categorie' => 'suspension'],
            
            // Climatisation & Chauffage
            ['code' => 'clim_recharge', 'nom' => 'Recharge climatisation', 'categorie' => 'climatisation'],
            ['code' => 'clim_reparation', 'nom' => 'Réparation climatisation', 'categorie' => 'climatisation'],
            ['code' => 'chauffage', 'nom' => 'Chauffage', 'categorie' => 'chauffage'],
            ['code' => 'ventilation', 'nom' => 'Ventilation', 'categorie' => 'climatisation'],
            
            // Électricité & Électronique
            ['code' => 'depannage_electrique', 'nom' => 'Dépannage électrique', 'categorie' => 'electricite'],
            ['code' => 'batterie', 'nom' => 'Batterie', 'categorie' => 'electricite'],
            ['code' => 'alternateur', 'nom' => 'Alternateur', 'categorie' => 'electricite'],
            ['code' => 'demarreur', 'nom' => 'Démarreur', 'categorie' => 'electricite'],
            ['code' => 'allumage', 'nom' => 'Système d\'allumage', 'categorie' => 'electricite'],
            ['code' => 'eclairage', 'nom' => 'Éclairage', 'categorie' => 'electricite'],
            ['code' => 'electronique_auto', 'nom' => 'Électronique automobile', 'categorie' => 'electronique'],
            ['code' => 'ordinateur_bord', 'nom' => 'Ordinateur de bord', 'categorie' => 'electronique'],
            ['code' => 'aide_conduite', 'nom' => 'Aides à la conduite', 'categorie' => 'electronique'],
            
            // Injection
            ['code' => 'injection_entretien', 'nom' => 'Entretien injection', 'categorie' => 'injection'],
            ['code' => 'injecteurs', 'nom' => 'Injecteurs', 'categorie' => 'injection'],
            ['code' => 'pompe_injection', 'nom' => 'Pompe à injection', 'categorie' => 'injection'],
            ['code' => 'carburation', 'nom' => 'Carburation', 'categorie' => 'injection'],
            
            // Échappement
            ['code' => 'pot_catalytique', 'nom' => 'Pot catalytique', 'categorie' => 'echappement'],
            ['code' => 'silencieux', 'nom' => 'Silencieux', 'categorie' => 'echappement'],
            ['code' => 'fap', 'nom' => 'Filtre à particules', 'categorie' => 'echappement'],
            ['code' => 'line_echappement', 'nom' => 'Ligne d\'échappement', 'categorie' => 'echappement'],
            
            // Carrosserie
            ['code' => 'carrosserie_reparation', 'nom' => 'Réparation carrosserie', 'categorie' => 'carrosserie'],
            ['code' => 'carrosserie_remplacement', 'nom' => 'Remplacement pièces carrosserie', 'categorie' => 'carrosserie'],
            ['code' => 'peinture_retouche', 'nom' => 'Peinture et retouche', 'categorie' => 'carrosserie'],
            ['code' => 'peinture_complete', 'nom' => 'Peinture complète', 'categorie' => 'carrosserie'],
            
            // Vitrerie
            ['code' => 'parebrise', 'nom' => 'Pare-brise', 'categorie' => 'vitrerie'],
            ['code' => 'vitres_laterales', 'nom' => 'Vitres latérales', 'categorie' => 'vitrerie'],
            ['code' => 'vitre_arriere', 'nom' => 'Vitre arrière', 'categorie' => 'vitrerie'],
            ['code' => 'reglages_optiques', 'nom' => 'Réglages optiques', 'categorie' => 'vitrerie'],
            
            // Pneumatique & Géométrie
            ['code' => 'pneus', 'nom' => 'Pneus', 'categorie' => 'pneumatique'],
            ['code' => 'equilibrage', 'nom' => 'Équilibrage', 'categorie' => 'pneumatique'],
            ['code' => 'geometrie_reglage', 'nom' => 'Réglage géométrie', 'categorie' => 'geometrie'],
            ['code' => 'parallellisme', 'nom' => 'Parallélisme', 'categorie' => 'geometrie'],
            
            // Contrôle technique
            ['code' => 'ct_controle', 'nom' => 'Contrôle technique', 'categorie' => 'controle_technique'],
            ['code' => 'ct_preparation', 'nom' => 'Préparation contrôle technique', 'categorie' => 'controle_technique'],
            
            // Divers
            ['code' => 'depannage_route', 'nom' => 'Dépannage sur route', 'categorie' => 'divers'],
            ['code' => 'montage_accessoires', 'nom' => 'Montage accessoires', 'categorie' => 'divers'],
            ['code' => 'nettoyage_injection', 'nom' => 'Nettoyage injection', 'categorie' => 'divers'],
            ['code' => 'entretien_preventif', 'nom' => 'Entretien préventif', 'categorie' => 'divers'],
        ];
        
        foreach ($competences as $competence) {
            DB::table('competences')->insert([
                'code' => $competence['code'],
                'nom' => $competence['nom'],
                'categorie' => $competence['categorie'],
                'description' => null,
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}