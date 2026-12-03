<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\MultiClinicManagerRecord;
use App\Models\MultiClinicManagerParty;
use App\Models\MultiClinicManagerCash;
use App\Models\MultiClinicManagerCrew;
use App\Models\MultiClinicManagerSupply;
use App\Models\MultiClinicManagerDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Willowyard Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4800000299',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@multi-clinic-manager.test'],
            [
                'name' => 'Elena Costa Willowyard',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+48000002991',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@multi-clinic-manager.test'],
            [
                'name' => 'Jonas Moreau Willowyard',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+48000002992',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Willowyard',
            'legal_name' => 'Willowyard Multi Clinic Manager',
            'tagline' => 'Multi Clinic Manager in Warsaw',
            'brand_color' => '#be123c',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Poland',
            'city' => 'Warsaw',
            'currency' => 'PLN',
            'address' => '399 Nowy Swiat, Warsaw, Poland',
            'timezone' => 'Europe/Warsaw',
            'locale' => 'pl_PL',
            'company_phone' => '+4800000299',
            'company_email' => 'hello@multi-clinic-manager.test',
            'whatsapp' => '4800000299',
            'service_area' => 'Warsaw, Poland',
            'tax_name' => 'VAT',
            'tax_rate' => '23',
            'invoice_prefix' => 'WILL-0299',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                MultiClinicManagerRecord::query()->updateOrCreate(
            ['chart_no' => 'Multi Clinic Manager record 1 · Elena Costa Willowyard · Willowyard'],
            [
                'chart_no' => 'Multi Clinic Manager record 1 · Elena Costa Willowyard · Willowyard',
                'clinician_name' => 'Elena Costa Willowyard',
                'fee_amount' => 921.00,
                'reference_code' => 'Warsaw Reference 1',
                'money_amount' => 921.00,
                'external_ref' => 'Warsaw External reference 1'
            ]
        );
        MultiClinicManagerRecord::query()->updateOrCreate(
            ['chart_no' => 'Multi Clinic Manager record 2 · Jonas Moreau Willowyard · Willowyard'],
            [
                'chart_no' => 'Multi Clinic Manager record 2 · Jonas Moreau Willowyard · Willowyard',
                'clinician_name' => 'Jonas Moreau Willowyard',
                'fee_amount' => 945.00,
                'reference_code' => 'Warsaw Reference 2',
                'money_amount' => 945.00,
                'external_ref' => 'Warsaw External reference 2'
            ]
        );
        MultiClinicManagerRecord::query()->updateOrCreate(
            ['chart_no' => 'Multi Clinic Manager record 3 · Ines Costa Willowyard · Willowyard'],
            [
                'chart_no' => 'Multi Clinic Manager record 3 · Ines Costa Willowyard · Willowyard',
                'clinician_name' => 'Ines Costa Willowyard',
                'fee_amount' => 969.00,
                'reference_code' => 'Warsaw Reference 3',
                'money_amount' => 969.00,
                'external_ref' => 'Warsaw External reference 3'
            ]
        );
        MultiClinicManagerRecord::query()->updateOrCreate(
            ['chart_no' => 'Multi Clinic Manager record 4 · Hugo Moreau Willowyard · Willowyard'],
            [
                'chart_no' => 'Multi Clinic Manager record 4 · Hugo Moreau Willowyard · Willowyard',
                'clinician_name' => 'Hugo Moreau Willowyard',
                'fee_amount' => 993.00,
                'reference_code' => 'Warsaw Reference 4',
                'money_amount' => 993.00,
                'external_ref' => 'Warsaw External reference 4'
            ]
        );
        MultiClinicManagerParty::query()->updateOrCreate(
            ['patient_name' => 'Multi Clinic Manager party 1 · Greta Costa Willowyard · Willowyard'],
            [
                'patient_name' => 'Multi Clinic Manager party 1 · Greta Costa Willowyard · Willowyard',
                'chart_no' => 'Warsaw Chart 1',
                'visit_count' => 31,
                'balance_due' => 932.00,
                'credit_ok' => true,
                'window_end' => '2026-12-03 08:15:00'
            ]
        );
        MultiClinicManagerParty::query()->updateOrCreate(
            ['patient_name' => 'Multi Clinic Manager party 2 · Luca Moreau Willowyard · Willowyard'],
            [
                'patient_name' => 'Multi Clinic Manager party 2 · Luca Moreau Willowyard · Willowyard',
                'chart_no' => 'Warsaw Chart 2',
                'visit_count' => 36,
                'balance_due' => 956.00,
                'credit_ok' => false,
                'window_end' => '2026-12-04 09:15:00'
            ]
        );
        MultiClinicManagerParty::query()->updateOrCreate(
            ['patient_name' => 'Multi Clinic Manager party 3 · Freya Costa Willowyard · Willowyard'],
            [
                'patient_name' => 'Multi Clinic Manager party 3 · Freya Costa Willowyard · Willowyard',
                'chart_no' => 'Warsaw Chart 3',
                'visit_count' => 41,
                'balance_due' => 980.00,
                'credit_ok' => true,
                'window_end' => '2026-12-05 10:15:00'
            ]
        );
        MultiClinicManagerParty::query()->updateOrCreate(
            ['patient_name' => 'Multi Clinic Manager party 4 · Mateo Moreau Willowyard · Willowyard'],
            [
                'patient_name' => 'Multi Clinic Manager party 4 · Mateo Moreau Willowyard · Willowyard',
                'chart_no' => 'Warsaw Chart 4',
                'visit_count' => 46,
                'balance_due' => 1004.00,
                'credit_ok' => false,
                'window_end' => '2026-12-06 11:15:00'
            ]
        );
        MultiClinicManagerCash::query()->updateOrCreate(
            ['currency_code' => 'Multi Clinic Manager cash 1 · Clara Costa Willowyard · Willowyard'],
            [
                'currency_code' => 'Multi Clinic Manager cash 1 · Clara Costa Willowyard · Willowyard',
                'money_note' => 'Multi Clinic Manager cash 1 · Clara Costa Willowyard · Willowyard is a healthcare row for Willowyard in Warsaw, Poland. The amount on this row is 943.00 PLN. It belongs on the Money · Willowyard book and is not reused by another application.',
                'issued_on' => '2026-12-03',
                'due_on' => '2026-12-03',
                'paid_amount' => 943.00,
                'money_state' => 'draft'
            ]
        );
        MultiClinicManagerCash::query()->updateOrCreate(
            ['currency_code' => 'Multi Clinic Manager cash 2 · Soren Moreau Willowyard · Willowyard'],
            [
                'currency_code' => 'Multi Clinic Manager cash 2 · Soren Moreau Willowyard · Willowyard',
                'money_note' => 'Multi Clinic Manager cash 2 · Soren Moreau Willowyard · Willowyard is a healthcare row for Willowyard in Warsaw, Poland. The amount on this row is 967.00 PLN. It belongs on the Money · Willowyard book and is not reused by another application.',
                'issued_on' => '2026-12-04',
                'due_on' => '2026-12-04',
                'paid_amount' => 967.00,
                'money_state' => 'sent'
            ]
        );
        MultiClinicManagerCash::query()->updateOrCreate(
            ['currency_code' => 'Multi Clinic Manager cash 3 · Petra Costa Willowyard · Willowyard'],
            [
                'currency_code' => 'Multi Clinic Manager cash 3 · Petra Costa Willowyard · Willowyard',
                'money_note' => 'Multi Clinic Manager cash 3 · Petra Costa Willowyard · Willowyard is a healthcare row for Willowyard in Warsaw, Poland. The amount on this row is 991.00 PLN. It belongs on the Money · Willowyard book and is not reused by another application.',
                'issued_on' => '2026-12-05',
                'due_on' => '2026-12-05',
                'paid_amount' => 991.00,
                'money_state' => 'partial'
            ]
        );
        MultiClinicManagerCash::query()->updateOrCreate(
            ['currency_code' => 'Multi Clinic Manager cash 4 · Nolan Moreau Willowyard · Willowyard'],
            [
                'currency_code' => 'Multi Clinic Manager cash 4 · Nolan Moreau Willowyard · Willowyard',
                'money_note' => 'Multi Clinic Manager cash 4 · Nolan Moreau Willowyard · Willowyard is a healthcare row for Willowyard in Warsaw, Poland. The amount on this row is 1015.00 PLN. It belongs on the Money · Willowyard book and is not reused by another application.',
                'issued_on' => '2026-12-06',
                'due_on' => '2026-12-06',
                'paid_amount' => 1015.00,
                'money_state' => 'paid'
            ]
        );
        MultiClinicManagerCrew::query()->updateOrCreate(
            ['station_name' => 'Multi Clinic Manager crew 1 · Elena Costa Willowyard · Willowyard'],
            [
                'station_name' => 'Multi Clinic Manager crew 1 · Elena Costa Willowyard · Willowyard',
                'overtime_ok' => true,
                'crew_note' => 'Multi Clinic Manager crew 1 · Elena Costa Willowyard · Willowyard is a healthcare row for Willowyard in Warsaw, Poland. The amount on this row is 954.00 PLN. It belongs on the Crew · Warsaw book and is not reused by another application.',
                'language_name' => 'Elena Costa Willowyard',
                'shift_name' => 'open',
                'hourly_rate' => 954.00
            ]
        );
        MultiClinicManagerCrew::query()->updateOrCreate(
            ['station_name' => 'Multi Clinic Manager crew 2 · Jonas Moreau Willowyard · Willowyard'],
            [
                'station_name' => 'Multi Clinic Manager crew 2 · Jonas Moreau Willowyard · Willowyard',
                'overtime_ok' => false,
                'crew_note' => 'Multi Clinic Manager crew 2 · Jonas Moreau Willowyard · Willowyard is a healthcare row for Willowyard in Warsaw, Poland. The amount on this row is 978.00 PLN. It belongs on the Crew · Warsaw book and is not reused by another application.',
                'language_name' => 'Jonas Moreau Willowyard',
                'shift_name' => 'mid',
                'hourly_rate' => 978.00
            ]
        );
        MultiClinicManagerCrew::query()->updateOrCreate(
            ['station_name' => 'Multi Clinic Manager crew 3 · Ines Costa Willowyard · Willowyard'],
            [
                'station_name' => 'Multi Clinic Manager crew 3 · Ines Costa Willowyard · Willowyard',
                'overtime_ok' => true,
                'crew_note' => 'Multi Clinic Manager crew 3 · Ines Costa Willowyard · Willowyard is a healthcare row for Willowyard in Warsaw, Poland. The amount on this row is 1002.00 PLN. It belongs on the Crew · Warsaw book and is not reused by another application.',
                'language_name' => 'Ines Costa Willowyard',
                'shift_name' => 'close',
                'hourly_rate' => 1002.00
            ]
        );
        MultiClinicManagerCrew::query()->updateOrCreate(
            ['station_name' => 'Multi Clinic Manager crew 4 · Hugo Moreau Willowyard · Willowyard'],
            [
                'station_name' => 'Multi Clinic Manager crew 4 · Hugo Moreau Willowyard · Willowyard',
                'overtime_ok' => false,
                'crew_note' => 'Multi Clinic Manager crew 4 · Hugo Moreau Willowyard · Willowyard is a healthcare row for Willowyard in Warsaw, Poland. The amount on this row is 1026.00 PLN. It belongs on the Crew · Warsaw book and is not reused by another application.',
                'language_name' => 'Hugo Moreau Willowyard',
                'shift_name' => 'night',
                'hourly_rate' => 1026.00
            ]
        );
        MultiClinicManagerSupply::query()->updateOrCreate(
            ['sku_code' => 'Multi Clinic Manager supply 1 · Greta Costa Willowyard · Willowyard'],
            [
                'sku_code' => 'Multi Clinic Manager supply 1 · Greta Costa Willowyard · Willowyard',
                'last_cost' => 965.00,
                'lead_days' => 31,
                'min_order' => 31,
                'quality_ok' => true,
                'warehouse_name' => 'Greta Costa Willowyard'
            ]
        );
        MultiClinicManagerSupply::query()->updateOrCreate(
            ['sku_code' => 'Multi Clinic Manager supply 2 · Luca Moreau Willowyard · Willowyard'],
            [
                'sku_code' => 'Multi Clinic Manager supply 2 · Luca Moreau Willowyard · Willowyard',
                'last_cost' => 989.00,
                'lead_days' => 36,
                'min_order' => 36,
                'quality_ok' => false,
                'warehouse_name' => 'Luca Moreau Willowyard'
            ]
        );
        MultiClinicManagerSupply::query()->updateOrCreate(
            ['sku_code' => 'Multi Clinic Manager supply 3 · Freya Costa Willowyard · Willowyard'],
            [
                'sku_code' => 'Multi Clinic Manager supply 3 · Freya Costa Willowyard · Willowyard',
                'last_cost' => 1013.00,
                'lead_days' => 41,
                'min_order' => 41,
                'quality_ok' => true,
                'warehouse_name' => 'Freya Costa Willowyard'
            ]
        );
        MultiClinicManagerSupply::query()->updateOrCreate(
            ['sku_code' => 'Multi Clinic Manager supply 4 · Mateo Moreau Willowyard · Willowyard'],
            [
                'sku_code' => 'Multi Clinic Manager supply 4 · Mateo Moreau Willowyard · Willowyard',
                'last_cost' => 1037.00,
                'lead_days' => 46,
                'min_order' => 46,
                'quality_ok' => false,
                'warehouse_name' => 'Mateo Moreau Willowyard'
            ]
        );
        MultiClinicManagerDiary::query()->updateOrCreate(
            ['location_name' => 'Multi Clinic Manager diary 1 · Clara Costa Willowyard · Willowyard'],
            [
                'location_name' => 'Multi Clinic Manager diary 1 · Clara Costa Willowyard · Willowyard',
                'entry_body' => 'Multi Clinic Manager diary 1 · Clara Costa Willowyard · Willowyard is a healthcare row for Willowyard in Warsaw, Poland. The amount on this row is 976.00 PLN. It belongs on the Diary · Willowyard book and is not reused by another application.',
                'severity' => 'info',
                'cost_impact' => 976.00,
                'diary_note' => 'Multi Clinic Manager diary 1 · Clara Costa Willowyard · Willowyard is a healthcare row for Willowyard in Warsaw, Poland. The amount on this row is 976.00 PLN. It belongs on the Diary · Willowyard book and is not reused by another application.',
                'happened_at' => '2026-12-03 08:15:00'
            ]
        );
        MultiClinicManagerDiary::query()->updateOrCreate(
            ['location_name' => 'Multi Clinic Manager diary 2 · Soren Moreau Willowyard · Willowyard'],
            [
                'location_name' => 'Multi Clinic Manager diary 2 · Soren Moreau Willowyard · Willowyard',
                'entry_body' => 'Multi Clinic Manager diary 2 · Soren Moreau Willowyard · Willowyard is a healthcare row for Willowyard in Warsaw, Poland. The amount on this row is 1000.00 PLN. It belongs on the Diary · Willowyard book and is not reused by another application.',
                'severity' => 'watch',
                'cost_impact' => 1000.00,
                'diary_note' => 'Multi Clinic Manager diary 2 · Soren Moreau Willowyard · Willowyard is a healthcare row for Willowyard in Warsaw, Poland. The amount on this row is 1000.00 PLN. It belongs on the Diary · Willowyard book and is not reused by another application.',
                'happened_at' => '2026-12-04 09:15:00'
            ]
        );
        MultiClinicManagerDiary::query()->updateOrCreate(
            ['location_name' => 'Multi Clinic Manager diary 3 · Petra Costa Willowyard · Willowyard'],
            [
                'location_name' => 'Multi Clinic Manager diary 3 · Petra Costa Willowyard · Willowyard',
                'entry_body' => 'Multi Clinic Manager diary 3 · Petra Costa Willowyard · Willowyard is a healthcare row for Willowyard in Warsaw, Poland. The amount on this row is 1024.00 PLN. It belongs on the Diary · Willowyard book and is not reused by another application.',
                'severity' => 'act',
                'cost_impact' => 1024.00,
                'diary_note' => 'Multi Clinic Manager diary 3 · Petra Costa Willowyard · Willowyard is a healthcare row for Willowyard in Warsaw, Poland. The amount on this row is 1024.00 PLN. It belongs on the Diary · Willowyard book and is not reused by another application.',
                'happened_at' => '2026-12-05 10:15:00'
            ]
        );
        MultiClinicManagerDiary::query()->updateOrCreate(
            ['location_name' => 'Multi Clinic Manager diary 4 · Nolan Moreau Willowyard · Willowyard'],
            [
                'location_name' => 'Multi Clinic Manager diary 4 · Nolan Moreau Willowyard · Willowyard',
                'entry_body' => 'Multi Clinic Manager diary 4 · Nolan Moreau Willowyard · Willowyard is a healthcare row for Willowyard in Warsaw, Poland. The amount on this row is 1048.00 PLN. It belongs on the Diary · Willowyard book and is not reused by another application.',
                'severity' => 'stop',
                'cost_impact' => 1048.00,
                'diary_note' => 'Multi Clinic Manager diary 4 · Nolan Moreau Willowyard · Willowyard is a healthcare row for Willowyard in Warsaw, Poland. The amount on this row is 1048.00 PLN. It belongs on the Diary · Willowyard book and is not reused by another application.',
                'happened_at' => '2026-12-06 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'multi-clinic-manager-open'],
            [
                'title' => 'How Willowyard opens Multi Clinic Manager',
                'excerpt' => 'Willowyard keeps Multi Clinic Manager on one screen so a healthcare team in Warsaw can see jobs, stock, and cash together.',
                'body' => 'Willowyard in Warsaw runs Multi Clinic Manager from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'multi-clinic-manager-monday'],
            [
                'title' => 'Multi Clinic Manager Monday checklist',
                'category' => 'healthcare',
                'body' => 'Open Multi Clinic Manager, then Money · Willowyard, then Diary · Willowyard. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
