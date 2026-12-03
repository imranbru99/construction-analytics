<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ConstructionAnalyticsRecord;
use App\Models\ConstructionAnalyticsParty;
use App\Models\ConstructionAnalyticsCash;
use App\Models\ConstructionAnalyticsCrew;
use App\Models\ConstructionAnalyticsSupply;
use App\Models\ConstructionAnalyticsDiary;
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
                'name' => 'Sableforge Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4900000245',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@construction-analytics.test'],
            [
                'name' => 'Elena Silva Sableforge',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+49000002451',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@construction-analytics.test'],
            [
                'name' => 'Jonas Horvat Sableforge',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+49000002452',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Sableforge',
            'legal_name' => 'Sableforge Construction Analytics',
            'tagline' => 'Construction Analytics in Berlin',
            'brand_color' => '#7c2d12',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Germany',
            'city' => 'Berlin',
            'currency' => 'EUR',
            'address' => '345 Friedrichstrasse, Berlin, Germany',
            'timezone' => 'Europe/Berlin',
            'locale' => 'de_DE',
            'company_phone' => '+4900000245',
            'company_email' => 'hello@construction-analytics.test',
            'whatsapp' => '4900000245',
            'service_area' => 'Berlin, Germany',
            'tax_name' => 'MwSt',
            'tax_rate' => '19',
            'invoice_prefix' => 'SABL-0245',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ConstructionAnalyticsRecord::query()->updateOrCreate(
            ['job_code' => 'Construction Analytics record 1 · Elena Silva Sableforge · Sableforge'],
            [
                'job_code' => 'Construction Analytics record 1 · Elena Silva Sableforge · Sableforge',
                'site_name' => 'Elena Silva Sableforge',
                'percent_done' => 67,
                'money_amount' => 4695.00,
                'approved_flag' => true,
                'sequence_no' => 67
            ]
        );
        ConstructionAnalyticsRecord::query()->updateOrCreate(
            ['job_code' => 'Construction Analytics record 2 · Jonas Horvat Sableforge · Sableforge'],
            [
                'job_code' => 'Construction Analytics record 2 · Jonas Horvat Sableforge · Sableforge',
                'site_name' => 'Jonas Horvat Sableforge',
                'percent_done' => 72,
                'money_amount' => 4719.00,
                'approved_flag' => false,
                'sequence_no' => 72
            ]
        );
        ConstructionAnalyticsRecord::query()->updateOrCreate(
            ['job_code' => 'Construction Analytics record 3 · Ines Silva Sableforge · Sableforge'],
            [
                'job_code' => 'Construction Analytics record 3 · Ines Silva Sableforge · Sableforge',
                'site_name' => 'Ines Silva Sableforge',
                'percent_done' => 77,
                'money_amount' => 4743.00,
                'approved_flag' => true,
                'sequence_no' => 77
            ]
        );
        ConstructionAnalyticsRecord::query()->updateOrCreate(
            ['job_code' => 'Construction Analytics record 4 · Hugo Horvat Sableforge · Sableforge'],
            [
                'job_code' => 'Construction Analytics record 4 · Hugo Horvat Sableforge · Sableforge',
                'site_name' => 'Hugo Horvat Sableforge',
                'percent_done' => 82,
                'money_amount' => 4767.00,
                'approved_flag' => false,
                'sequence_no' => 82
            ]
        );
        ConstructionAnalyticsParty::query()->updateOrCreate(
            ['account_name' => 'Construction Analytics party 1 · Greta Silva Sableforge · Sableforge'],
            [
                'account_name' => 'Construction Analytics party 1 · Greta Silva Sableforge · Sableforge',
                'contact_name' => 'Greta Silva Sableforge',
                'city_name' => 'Greta Silva Sableforge',
                'tax_amount' => 4706.00,
                'external_ref' => 'Berlin External reference 1',
                'condition_note' => 'Construction Analytics party 1 · Greta Silva Sableforge · Sableforge is a construction row for Sableforge in Berlin, Germany. The amount on this row is 4706.00 EUR. It belongs on the Accounts · Construction Analytics book and is not reused by another application.'
            ]
        );
        ConstructionAnalyticsParty::query()->updateOrCreate(
            ['account_name' => 'Construction Analytics party 2 · Luca Horvat Sableforge · Sableforge'],
            [
                'account_name' => 'Construction Analytics party 2 · Luca Horvat Sableforge · Sableforge',
                'contact_name' => 'Luca Horvat Sableforge',
                'city_name' => 'Luca Horvat Sableforge',
                'tax_amount' => 4730.00,
                'external_ref' => 'Berlin External reference 2',
                'condition_note' => 'Construction Analytics party 2 · Luca Horvat Sableforge · Sableforge is a construction row for Sableforge in Berlin, Germany. The amount on this row is 4730.00 EUR. It belongs on the Accounts · Construction Analytics book and is not reused by another application.'
            ]
        );
        ConstructionAnalyticsParty::query()->updateOrCreate(
            ['account_name' => 'Construction Analytics party 3 · Freya Silva Sableforge · Sableforge'],
            [
                'account_name' => 'Construction Analytics party 3 · Freya Silva Sableforge · Sableforge',
                'contact_name' => 'Freya Silva Sableforge',
                'city_name' => 'Freya Silva Sableforge',
                'tax_amount' => 4754.00,
                'external_ref' => 'Berlin External reference 3',
                'condition_note' => 'Construction Analytics party 3 · Freya Silva Sableforge · Sableforge is a construction row for Sableforge in Berlin, Germany. The amount on this row is 4754.00 EUR. It belongs on the Accounts · Construction Analytics book and is not reused by another application.'
            ]
        );
        ConstructionAnalyticsParty::query()->updateOrCreate(
            ['account_name' => 'Construction Analytics party 4 · Mateo Horvat Sableforge · Sableforge'],
            [
                'account_name' => 'Construction Analytics party 4 · Mateo Horvat Sableforge · Sableforge',
                'contact_name' => 'Mateo Horvat Sableforge',
                'city_name' => 'Mateo Horvat Sableforge',
                'tax_amount' => 4778.00,
                'external_ref' => 'Berlin External reference 4',
                'condition_note' => 'Construction Analytics party 4 · Mateo Horvat Sableforge · Sableforge is a construction row for Sableforge in Berlin, Germany. The amount on this row is 4778.00 EUR. It belongs on the Accounts · Construction Analytics book and is not reused by another application.'
            ]
        );
        ConstructionAnalyticsCash::query()->updateOrCreate(
            ['payer_name' => 'Construction Analytics cash 1 · Clara Silva Sableforge · Sableforge'],
            [
                'payer_name' => 'Construction Analytics cash 1 · Clara Silva Sableforge · Sableforge',
                'net_amount' => 4717.00,
                'paid_amount' => 4717.00,
                'receipt_sent' => true,
                'late_fee' => 4717.00,
                'approved_flag' => true
            ]
        );
        ConstructionAnalyticsCash::query()->updateOrCreate(
            ['payer_name' => 'Construction Analytics cash 2 · Soren Horvat Sableforge · Sableforge'],
            [
                'payer_name' => 'Construction Analytics cash 2 · Soren Horvat Sableforge · Sableforge',
                'net_amount' => 4741.00,
                'paid_amount' => 4741.00,
                'receipt_sent' => false,
                'late_fee' => 4741.00,
                'approved_flag' => false
            ]
        );
        ConstructionAnalyticsCash::query()->updateOrCreate(
            ['payer_name' => 'Construction Analytics cash 3 · Petra Silva Sableforge · Sableforge'],
            [
                'payer_name' => 'Construction Analytics cash 3 · Petra Silva Sableforge · Sableforge',
                'net_amount' => 4765.00,
                'paid_amount' => 4765.00,
                'receipt_sent' => true,
                'late_fee' => 4765.00,
                'approved_flag' => true
            ]
        );
        ConstructionAnalyticsCash::query()->updateOrCreate(
            ['payer_name' => 'Construction Analytics cash 4 · Nolan Horvat Sableforge · Sableforge'],
            [
                'payer_name' => 'Construction Analytics cash 4 · Nolan Horvat Sableforge · Sableforge',
                'net_amount' => 4789.00,
                'paid_amount' => 4789.00,
                'receipt_sent' => false,
                'late_fee' => 4789.00,
                'approved_flag' => false
            ]
        );
        ConstructionAnalyticsCrew::query()->updateOrCreate(
            ['role_title' => 'Construction Analytics crew 1 · Elena Silva Sableforge · Sableforge'],
            [
                'role_title' => 'Construction Analytics crew 1 · Elena Silva Sableforge · Sableforge',
                'phone_no' => 'Berlin Phone 1',
                'overtime_ok' => true,
                'crew_note' => 'Construction Analytics crew 1 · Elena Silva Sableforge · Sableforge is a construction row for Sableforge in Berlin, Germany. The amount on this row is 4728.00 EUR. It belongs on the Crew · Berlin book and is not reused by another application.',
                'emergency_name' => 'Elena Silva Sableforge',
                'language_name' => 'Elena Silva Sableforge'
            ]
        );
        ConstructionAnalyticsCrew::query()->updateOrCreate(
            ['role_title' => 'Construction Analytics crew 2 · Jonas Horvat Sableforge · Sableforge'],
            [
                'role_title' => 'Construction Analytics crew 2 · Jonas Horvat Sableforge · Sableforge',
                'phone_no' => 'Berlin Phone 2',
                'overtime_ok' => false,
                'crew_note' => 'Construction Analytics crew 2 · Jonas Horvat Sableforge · Sableforge is a construction row for Sableforge in Berlin, Germany. The amount on this row is 4752.00 EUR. It belongs on the Crew · Berlin book and is not reused by another application.',
                'emergency_name' => 'Jonas Horvat Sableforge',
                'language_name' => 'Jonas Horvat Sableforge'
            ]
        );
        ConstructionAnalyticsCrew::query()->updateOrCreate(
            ['role_title' => 'Construction Analytics crew 3 · Ines Silva Sableforge · Sableforge'],
            [
                'role_title' => 'Construction Analytics crew 3 · Ines Silva Sableforge · Sableforge',
                'phone_no' => 'Berlin Phone 3',
                'overtime_ok' => true,
                'crew_note' => 'Construction Analytics crew 3 · Ines Silva Sableforge · Sableforge is a construction row for Sableforge in Berlin, Germany. The amount on this row is 4776.00 EUR. It belongs on the Crew · Berlin book and is not reused by another application.',
                'emergency_name' => 'Ines Silva Sableforge',
                'language_name' => 'Ines Silva Sableforge'
            ]
        );
        ConstructionAnalyticsCrew::query()->updateOrCreate(
            ['role_title' => 'Construction Analytics crew 4 · Hugo Horvat Sableforge · Sableforge'],
            [
                'role_title' => 'Construction Analytics crew 4 · Hugo Horvat Sableforge · Sableforge',
                'phone_no' => 'Berlin Phone 4',
                'overtime_ok' => false,
                'crew_note' => 'Construction Analytics crew 4 · Hugo Horvat Sableforge · Sableforge is a construction row for Sableforge in Berlin, Germany. The amount on this row is 4800.00 EUR. It belongs on the Crew · Berlin book and is not reused by another application.',
                'emergency_name' => 'Hugo Horvat Sableforge',
                'language_name' => 'Hugo Horvat Sableforge'
            ]
        );
        ConstructionAnalyticsSupply::query()->updateOrCreate(
            ['item_name' => 'Construction Analytics supply 1 · Greta Silva Sableforge · Sableforge'],
            [
                'item_name' => 'Construction Analytics supply 1 · Greta Silva Sableforge · Sableforge',
                'lead_days' => 67,
                'preferred' => true,
                'contract_until' => '2026-12-03',
                'tax_number' => 'Berlin Tax number 1',
                'currency_code' => 'Berlin Currency 1'
            ]
        );
        ConstructionAnalyticsSupply::query()->updateOrCreate(
            ['item_name' => 'Construction Analytics supply 2 · Luca Horvat Sableforge · Sableforge'],
            [
                'item_name' => 'Construction Analytics supply 2 · Luca Horvat Sableforge · Sableforge',
                'lead_days' => 72,
                'preferred' => false,
                'contract_until' => '2026-12-04',
                'tax_number' => 'Berlin Tax number 2',
                'currency_code' => 'Berlin Currency 2'
            ]
        );
        ConstructionAnalyticsSupply::query()->updateOrCreate(
            ['item_name' => 'Construction Analytics supply 3 · Freya Silva Sableforge · Sableforge'],
            [
                'item_name' => 'Construction Analytics supply 3 · Freya Silva Sableforge · Sableforge',
                'lead_days' => 77,
                'preferred' => true,
                'contract_until' => '2026-12-05',
                'tax_number' => 'Berlin Tax number 3',
                'currency_code' => 'Berlin Currency 3'
            ]
        );
        ConstructionAnalyticsSupply::query()->updateOrCreate(
            ['item_name' => 'Construction Analytics supply 4 · Mateo Horvat Sableforge · Sableforge'],
            [
                'item_name' => 'Construction Analytics supply 4 · Mateo Horvat Sableforge · Sableforge',
                'lead_days' => 82,
                'preferred' => false,
                'contract_until' => '2026-12-06',
                'tax_number' => 'Berlin Tax number 4',
                'currency_code' => 'Berlin Currency 4'
            ]
        );
        ConstructionAnalyticsDiary::query()->updateOrCreate(
            ['witness_name' => 'Construction Analytics diary 1 · Clara Silva Sableforge · Sableforge'],
            [
                'witness_name' => 'Construction Analytics diary 1 · Clara Silva Sableforge · Sableforge',
                'attachment_ref' => 'Berlin File reference 1',
                'cost_impact' => 4750.00,
                'happened_on' => '2026-12-03',
                'closed_flag' => true,
                'severity' => 'info'
            ]
        );
        ConstructionAnalyticsDiary::query()->updateOrCreate(
            ['witness_name' => 'Construction Analytics diary 2 · Soren Horvat Sableforge · Sableforge'],
            [
                'witness_name' => 'Construction Analytics diary 2 · Soren Horvat Sableforge · Sableforge',
                'attachment_ref' => 'Berlin File reference 2',
                'cost_impact' => 4774.00,
                'happened_on' => '2026-12-04',
                'closed_flag' => false,
                'severity' => 'watch'
            ]
        );
        ConstructionAnalyticsDiary::query()->updateOrCreate(
            ['witness_name' => 'Construction Analytics diary 3 · Petra Silva Sableforge · Sableforge'],
            [
                'witness_name' => 'Construction Analytics diary 3 · Petra Silva Sableforge · Sableforge',
                'attachment_ref' => 'Berlin File reference 3',
                'cost_impact' => 4798.00,
                'happened_on' => '2026-12-05',
                'closed_flag' => true,
                'severity' => 'act'
            ]
        );
        ConstructionAnalyticsDiary::query()->updateOrCreate(
            ['witness_name' => 'Construction Analytics diary 4 · Nolan Horvat Sableforge · Sableforge'],
            [
                'witness_name' => 'Construction Analytics diary 4 · Nolan Horvat Sableforge · Sableforge',
                'attachment_ref' => 'Berlin File reference 4',
                'cost_impact' => 4822.00,
                'happened_on' => '2026-12-06',
                'closed_flag' => false,
                'severity' => 'stop'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'construction-analytics-open'],
            [
                'title' => 'How Sableforge opens Construction Analytics',
                'excerpt' => 'Open Sableforge when the site in Berlin needs Construction Analytics handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Sableforge in Berlin runs Construction Analytics from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'construction-analytics-monday'],
            [
                'title' => 'Construction Analytics Monday checklist',
                'category' => 'construction',
                'body' => 'Open Construction Analytics, then Money · Sableforge, then Diary · Sableforge. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
