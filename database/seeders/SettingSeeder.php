<?php

namespace Database\Seeders;

use App\Models\CompanySetting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'company_name', 'value' => 'BPR Business Personnel Resource', 'group' => 'company', 'description' => 'Company legal name'],
            ['key' => 'company_legal_name', 'value' => 'BPR S.A. de C.V.', 'group' => 'company', 'description' => 'Company legal name for documents'],
            ['key' => 'company_address', 'value' => 'Av. Principal 1234, Torre BPR, Piso 15, Ciudad de México, CP 06600', 'group' => 'company', 'description' => 'Company headquarters address'],
            ['key' => 'company_phone', 'value' => '+52 55 1234 5678', 'group' => 'company', 'description' => 'Company main phone number'],
            ['key' => 'company_email', 'value' => 'info@bpr.com', 'group' => 'company', 'description' => 'Company general email'],
            ['key' => 'company_website', 'value' => 'https://www.bpr.com', 'group' => 'company', 'description' => 'Company website URL'],
            ['key' => 'tax_id', 'value' => 'BPR-220101-ABC', 'group' => 'company', 'description' => 'Company tax identification number'],
            ['key' => 'vacation_days_per_year', 'value' => '15', 'group' => 'hr', 'description' => 'Default vacation days per year for employees'],
            ['key' => 'max_overtime_hours', 'value' => '40', 'group' => 'hr', 'description' => 'Maximum overtime hours allowed per month'],
            ['key' => 'working_hours_per_day', 'value' => '8', 'group' => 'hr', 'description' => 'Standard working hours per day'],
            ['key' => 'working_days_per_week', 'value' => '5', 'group' => 'hr', 'description' => 'Standard working days per week'],
            ['key' => 'currency', 'value' => 'MXN', 'group' => 'general', 'description' => 'Default currency for salary and expenses'],
            ['key' => 'timezone', 'value' => 'America/Mexico_City', 'group' => 'general', 'description' => 'Default timezone for the system'],
            ['key' => 'date_format', 'value' => 'd/m/Y', 'group' => 'general', 'description' => 'Date display format'],
            ['key' => 'enable_attendance_tracking', 'value' => '1', 'group' => 'hr', 'description' => 'Enable attendance tracking module'],
            ['key' => 'enable_auto_approval', 'value' => '0', 'group' => 'hr', 'description' => 'Auto-approve leave requests'],
            ['key' => 'probation_period_days', 'value' => '90', 'group' => 'hr', 'description' => 'Probation period in days for new employees'],
            ['key' => 'notice_period_days', 'value' => '30', 'group' => 'hr', 'description' => 'Notice period required for resignation'],
        ];

        foreach ($settings as $setting) {
            CompanySetting::firstOrCreate(['key' => $setting['key']], $setting);
        }
    }
}
