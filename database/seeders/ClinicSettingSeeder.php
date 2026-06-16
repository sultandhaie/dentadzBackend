<?php

namespace Database\Seeders;

use App\Models\ClinicSetting;
use Illuminate\Database\Seeder;

class ClinicSettingSeeder extends Seeder
{
    public function run(): void
    {
        $clinic = \App\Models\Clinic::first();

        $settings = [
            // General
            ['key' => 'clinic_name', 'value' => 'Cabinet Dentaire DentaDZ', 'group' => 'general', 'type' => 'string', 'label' => 'Nom du cabinet', 'is_public' => true],
            ['key' => 'clinic_specialty', 'value' => 'Cabinet dentaire', 'group' => 'general', 'type' => 'string', 'label' => 'Spécialité', 'is_public' => true],
            ['key' => 'clinic_phone', 'value' => '0555 12 34 56', 'group' => 'general', 'type' => 'string', 'label' => 'Téléphone', 'is_public' => true],
            ['key' => 'clinic_email', 'value' => 'contact@dentadz.dz', 'group' => 'general', 'type' => 'string', 'label' => 'Email', 'is_public' => true],
            ['key' => 'clinic_address', 'value' => '12 Rue des Frères Bouadou, Oran, Algérie', 'group' => 'general', 'type' => 'string', 'label' => 'Adresse', 'is_public' => true],
            ['key' => 'clinic_website', 'value' => 'https://dentadz.dz', 'group' => 'general', 'type' => 'string', 'label' => 'Site web', 'is_public' => true],
            
            // Preferences
            ['key' => 'language', 'value' => 'Français', 'group' => 'preferences', 'type' => 'string', 'label' => 'Langue de l\'interface', 'is_public' => true],
            ['key' => 'timezone', 'value' => '(UTC+1) Afrique/Alger', 'group' => 'preferences', 'type' => 'string', 'label' => 'Fuseau horaire', 'is_public' => true],
            ['key' => 'date_format', 'value' => 'DD MMM YYYY (10 Juin 2026)', 'group' => 'preferences', 'type' => 'string', 'label' => 'Format de date', 'is_public' => true],
            ['key' => 'time_format', 'value' => '24 heures (14:30)', 'group' => 'preferences', 'type' => 'string', 'label' => 'Format d\'heure', 'is_public' => true],
            ['key' => 'currency', 'value' => 'Dinar Algérien (DA)', 'group' => 'preferences', 'type' => 'string', 'label' => 'Devise', 'is_public' => true],
            ['key' => 'theme', 'value' => 'Clair', 'group' => 'preferences', 'type' => 'string', 'label' => 'Thème', 'is_public' => true],
            
            // Appointments
            ['key' => 'default_appointment_duration', 'value' => '30 minutes', 'group' => 'appointments', 'type' => 'string', 'label' => 'Durée par défaut d\'un rendez-vous', 'is_public' => false],
            ['key' => 'appointment_interval', 'value' => '15 minutes', 'group' => 'appointments', 'type' => 'string', 'label' => 'Intervalle entre les rendez-vous', 'is_public' => false],
            ['key' => 'allow_online_booking', 'value' => 'true', 'group' => 'appointments', 'type' => 'boolean', 'label' => 'Autoriser la prise de rendez-vous en ligne', 'is_public' => false],
            ['key' => 'auto_reminder_sms', 'value' => 'true', 'group' => 'appointments', 'type' => 'boolean', 'label' => 'Rappel automatique par SMS/Email', 'is_public' => false],
            ['key' => 'new_appointment_notifications', 'value' => 'true', 'group' => 'appointments', 'type' => 'boolean', 'label' => 'Notifications des nouveaux rendez-vous', 'is_public' => false],
            
            // Payments
            ['key' => 'vat_rate', 'value' => '19', 'group' => 'payments', 'type' => 'integer', 'label' => 'Taux de TVA (%)', 'is_public' => false],
            ['key' => 'invoice_prefix', 'value' => 'FAC-2026-', 'group' => 'payments', 'type' => 'string', 'label' => 'Préfixe des factures', 'is_public' => false],
            ['key' => 'payment_terms', 'value' => 'Paiement immédiat', 'group' => 'payments', 'type' => 'string', 'label' => 'Conditions de paiement', 'is_public' => false],
            ['key' => 'enable_discounts', 'value' => 'true', 'group' => 'payments', 'type' => 'boolean', 'label' => 'Activer les remises', 'is_public' => false],
            ['key' => 'show_ttc_prices', 'value' => 'true', 'group' => 'payments', 'type' => 'boolean', 'label' => 'Afficher les prix TTC', 'is_public' => false],
            
            // Medical
            ['key' => 'dental_numbering_system', 'value' => 'FDI (Système international)', 'group' => 'medical', 'type' => 'string', 'label' => 'Système de numérotation dentaire', 'is_public' => false],
            ['key' => 'measurement_units', 'value' => 'Métrique (mm, cm, kg)', 'group' => 'medical', 'type' => 'string', 'label' => 'Unités de mesure', 'is_public' => false],
            ['key' => 'show_patient_allergies', 'value' => 'true', 'group' => 'medical', 'type' => 'boolean', 'label' => 'Afficher les allergies patients', 'is_public' => false],
            ['key' => 'default_prescription_template', 'value' => 'Modèle standard', 'group' => 'medical', 'type' => 'string', 'label' => 'Modèles d\'ordonnances par défaut', 'is_public' => false],
            
            // Other
            ['key' => 'results_per_page', 'value' => '10', 'group' => 'other', 'type' => 'integer', 'label' => 'Nombre de résultats par page', 'is_public' => false],
            ['key' => 'session_timeout', 'value' => '60', 'group' => 'other', 'type' => 'integer', 'label' => 'Délai de session (minutes)', 'is_public' => false],
            ['key' => 'maintenance_mode', 'value' => 'false', 'group' => 'other', 'type' => 'boolean', 'label' => 'Mode maintenance', 'is_public' => false],
        ];

        foreach ($settings as $setting) {
            $setting['clinic_id'] = $clinic->id;
            ClinicSetting::create($setting);
        }
    }
}