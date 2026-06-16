<?php

namespace Database\Seeders;

use App\Models\Treatment;
use Illuminate\Database\Seeder;

class TreatmentSeeder extends Seeder
{
    public function run(): void
    {
        $clinic = \App\Models\Clinic::first();

        $treatments = [
            ['name' => 'Détartrage', 'description' => 'Nettoyage complet des dents', 'category' => 'Préventif', 'duration' => '30 min', 'price' => 3000, 'cost_price' => 800, 'status' => 'Actif'],
            ['name' => 'Consultation', 'description' => 'Examen et diagnostic', 'category' => 'Diagnostic', 'duration' => '20 min', 'price' => 1500, 'cost_price' => 300, 'status' => 'Actif'],
            ['name' => 'Plombage', 'description' => 'Obturation dentaire', 'category' => 'Conservateur', 'duration' => '45 min', 'price' => 4000, 'cost_price' => 1200, 'status' => 'Actif'],
            ['name' => 'Extraction', 'description' => 'Extraction dentaire simple', 'category' => 'Chirurgical', 'duration' => '30 min', 'price' => 5000, 'cost_price' => 1500, 'status' => 'Actif'],
            ['name' => 'Orthodontie', 'description' => 'Traitement orthodontique', 'category' => 'Orthodontie', 'duration' => '60 min', 'price' => 25000, 'cost_price' => 8000, 'status' => 'Actif'],
            ['name' => 'Blanchiment', 'description' => 'Blanchiment dentaire', 'category' => 'Esthétique', 'duration' => '60 min', 'price' => 8000, 'cost_price' => 2200, 'status' => 'Actif'],
            ['name' => 'Couronne', 'description' => 'Couronne céramique', 'category' => 'Prothèse', 'duration' => '90 min', 'price' => 18000, 'cost_price' => 7000, 'status' => 'Actif'],
            ['name' => 'Implant dentaire', 'description' => 'Pose d\'implant', 'category' => 'Chirurgical', 'duration' => '120 min', 'price' => 60000, 'cost_price' => 32000, 'status' => 'Inactif'],
            ['name' => 'Traitement canalaire', 'description' => 'Traitement de canal', 'category' => 'Conservateur', 'duration' => '60 min', 'price' => 12000, 'cost_price' => 3500, 'status' => 'Actif'],
            ['name' => 'Bridge', 'description' => 'Bridge dentaire', 'category' => 'Prothèse', 'duration' => '90 min', 'price' => 35000, 'cost_price' => 15000, 'status' => 'Actif'],
            ['name' => 'Prothèse amovible', 'description' => 'Prothèse partielle amovible', 'category' => 'Prothèse', 'duration' => '60 min', 'price' => 22000, 'cost_price' => 8000, 'status' => 'Actif'],
            ['name' => 'Scellement de fissures', 'description' => 'Prévention caries', 'category' => 'Préventif', 'duration' => '15 min', 'price' => 800, 'cost_price' => 200, 'status' => 'Actif'],
            ['name' => 'Radiographie panoramique', 'description' => 'Radiographie complète', 'category' => 'Diagnostic', 'duration' => '10 min', 'price' => 1500, 'cost_price' => 300, 'status' => 'Actif'],
            ['name' => 'Chirurgie parodontale', 'description' => 'Traitement gencives', 'category' => 'Chirurgical', 'duration' => '45 min', 'price' => 8000, 'cost_price' => 2500, 'status' => 'Actif'],
            ['name' => 'Facettes dentaires', 'description' => 'Facettes esthétiques', 'category' => 'Esthétique', 'duration' => '120 min', 'price' => 45000, 'cost_price' => 18000, 'status' => 'Actif'],
        ];

        foreach ($treatments as $index => $treatment) {
            $code = 'TRT-' . str_pad($index + 1, 3, '0', STR_PAD_LEFT);
            Treatment::create(array_merge($treatment, ['code' => $code, 'clinic_id' => $clinic->id]));
        }
    }
}