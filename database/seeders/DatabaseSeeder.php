<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ProductionSchedulerRecord;
use App\Models\ProductionSchedulerParty;
use App\Models\ProductionSchedulerCash;
use App\Models\ProductionSchedulerCrew;
use App\Models\ProductionSchedulerSupply;
use App\Models\ProductionSchedulerDiary;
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
                'name' => 'Summithouse Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4700000160',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@production-scheduler.test'],
            [
                'name' => 'Elena Horvat Summithouse',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+47000001601',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@production-scheduler.test'],
            [
                'name' => 'Jonas Silva Summithouse',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+47000001602',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Summithouse',
            'legal_name' => 'Summithouse Production Scheduler',
            'tagline' => 'Production Scheduler in Oslo',
            'brand_color' => '#0f766e',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Norway',
            'city' => 'Oslo',
            'currency' => 'NOK',
            'address' => '260 Karl Johans gate, Oslo, Norway',
            'timezone' => 'Europe/Oslo',
            'locale' => 'nb_NO',
            'company_phone' => '+4700000160',
            'company_email' => 'hello@production-scheduler.test',
            'whatsapp' => '4700000160',
            'service_area' => 'Oslo, Norway',
            'tax_name' => 'MVA',
            'tax_rate' => '25',
            'invoice_prefix' => 'SUMM-0160',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ProductionSchedulerRecord::query()->updateOrCreate(
            ['work_order_no' => 'Production Scheduler record 1 · Elena Horvat Summithouse · Summithouse'],
            [
                'work_order_no' => 'Production Scheduler record 1 · Elena Horvat Summithouse · Summithouse',
                'batch_code' => 'Oslo Batch 1',
                'qty_good' => 72,
                'unit_cost' => 3080.00,
                'location_name' => 'Elena Horvat Summithouse',
                'renewal_on' => '2026-12-26'
            ]
        );
        ProductionSchedulerRecord::query()->updateOrCreate(
            ['work_order_no' => 'Production Scheduler record 2 · Jonas Silva Summithouse · Summithouse'],
            [
                'work_order_no' => 'Production Scheduler record 2 · Jonas Silva Summithouse · Summithouse',
                'batch_code' => 'Oslo Batch 2',
                'qty_good' => 77,
                'unit_cost' => 3104.00,
                'location_name' => 'Jonas Silva Summithouse',
                'renewal_on' => '2026-12-27'
            ]
        );
        ProductionSchedulerRecord::query()->updateOrCreate(
            ['work_order_no' => 'Production Scheduler record 3 · Ines Horvat Summithouse · Summithouse'],
            [
                'work_order_no' => 'Production Scheduler record 3 · Ines Horvat Summithouse · Summithouse',
                'batch_code' => 'Oslo Batch 3',
                'qty_good' => 82,
                'unit_cost' => 3128.00,
                'location_name' => 'Ines Horvat Summithouse',
                'renewal_on' => '2026-12-01'
            ]
        );
        ProductionSchedulerRecord::query()->updateOrCreate(
            ['work_order_no' => 'Production Scheduler record 4 · Hugo Silva Summithouse · Summithouse'],
            [
                'work_order_no' => 'Production Scheduler record 4 · Hugo Silva Summithouse · Summithouse',
                'batch_code' => 'Oslo Batch 4',
                'qty_good' => 87,
                'unit_cost' => 3152.00,
                'location_name' => 'Hugo Silva Summithouse',
                'renewal_on' => '2026-12-02'
            ]
        );
        ProductionSchedulerParty::query()->updateOrCreate(
            ['account_name' => 'Production Scheduler party 1 · Greta Horvat Summithouse · Summithouse'],
            [
                'account_name' => 'Production Scheduler party 1 · Greta Horvat Summithouse · Summithouse',
                'contact_name' => 'Greta Horvat Summithouse',
                'city_name' => 'Greta Horvat Summithouse',
                'credit_ok' => true,
                'owner_name' => 'Greta Horvat Summithouse',
                'balance_due' => 3091.00
            ]
        );
        ProductionSchedulerParty::query()->updateOrCreate(
            ['account_name' => 'Production Scheduler party 2 · Luca Silva Summithouse · Summithouse'],
            [
                'account_name' => 'Production Scheduler party 2 · Luca Silva Summithouse · Summithouse',
                'contact_name' => 'Luca Silva Summithouse',
                'city_name' => 'Luca Silva Summithouse',
                'credit_ok' => false,
                'owner_name' => 'Luca Silva Summithouse',
                'balance_due' => 3115.00
            ]
        );
        ProductionSchedulerParty::query()->updateOrCreate(
            ['account_name' => 'Production Scheduler party 3 · Freya Horvat Summithouse · Summithouse'],
            [
                'account_name' => 'Production Scheduler party 3 · Freya Horvat Summithouse · Summithouse',
                'contact_name' => 'Freya Horvat Summithouse',
                'city_name' => 'Freya Horvat Summithouse',
                'credit_ok' => true,
                'owner_name' => 'Freya Horvat Summithouse',
                'balance_due' => 3139.00
            ]
        );
        ProductionSchedulerParty::query()->updateOrCreate(
            ['account_name' => 'Production Scheduler party 4 · Mateo Silva Summithouse · Summithouse'],
            [
                'account_name' => 'Production Scheduler party 4 · Mateo Silva Summithouse · Summithouse',
                'contact_name' => 'Mateo Silva Summithouse',
                'city_name' => 'Mateo Silva Summithouse',
                'credit_ok' => false,
                'owner_name' => 'Mateo Silva Summithouse',
                'balance_due' => 3163.00
            ]
        );
        ProductionSchedulerCash::query()->updateOrCreate(
            ['money_title' => 'Production Scheduler cash 1 · Clara Horvat Summithouse · Summithouse'],
            [
                'money_title' => 'Production Scheduler cash 1 · Clara Horvat Summithouse · Summithouse',
                'money_state' => 'draft',
                'reference_code' => 'Oslo Reference 1',
                'currency_code' => 'Oslo Currency 1',
                'approved_flag' => true,
                'money_note' => 'Production Scheduler cash 1 · Clara Horvat Summithouse · Summithouse is a manufacturing row for Summithouse in Oslo, Norway. The amount on this row is 3102.00 NOK. It belongs on the Money · Summithouse book and is not reused by another application.'
            ]
        );
        ProductionSchedulerCash::query()->updateOrCreate(
            ['money_title' => 'Production Scheduler cash 2 · Soren Silva Summithouse · Summithouse'],
            [
                'money_title' => 'Production Scheduler cash 2 · Soren Silva Summithouse · Summithouse',
                'money_state' => 'sent',
                'reference_code' => 'Oslo Reference 2',
                'currency_code' => 'Oslo Currency 2',
                'approved_flag' => false,
                'money_note' => 'Production Scheduler cash 2 · Soren Silva Summithouse · Summithouse is a manufacturing row for Summithouse in Oslo, Norway. The amount on this row is 3126.00 NOK. It belongs on the Money · Summithouse book and is not reused by another application.'
            ]
        );
        ProductionSchedulerCash::query()->updateOrCreate(
            ['money_title' => 'Production Scheduler cash 3 · Petra Horvat Summithouse · Summithouse'],
            [
                'money_title' => 'Production Scheduler cash 3 · Petra Horvat Summithouse · Summithouse',
                'money_state' => 'partial',
                'reference_code' => 'Oslo Reference 3',
                'currency_code' => 'Oslo Currency 3',
                'approved_flag' => true,
                'money_note' => 'Production Scheduler cash 3 · Petra Horvat Summithouse · Summithouse is a manufacturing row for Summithouse in Oslo, Norway. The amount on this row is 3150.00 NOK. It belongs on the Money · Summithouse book and is not reused by another application.'
            ]
        );
        ProductionSchedulerCash::query()->updateOrCreate(
            ['money_title' => 'Production Scheduler cash 4 · Nolan Silva Summithouse · Summithouse'],
            [
                'money_title' => 'Production Scheduler cash 4 · Nolan Silva Summithouse · Summithouse',
                'money_state' => 'paid',
                'reference_code' => 'Oslo Reference 4',
                'currency_code' => 'Oslo Currency 4',
                'approved_flag' => false,
                'money_note' => 'Production Scheduler cash 4 · Nolan Silva Summithouse · Summithouse is a manufacturing row for Summithouse in Oslo, Norway. The amount on this row is 3174.00 NOK. It belongs on the Money · Summithouse book and is not reused by another application.'
            ]
        );
        ProductionSchedulerCrew::query()->updateOrCreate(
            ['role_title' => 'Production Scheduler crew 1 · Elena Horvat Summithouse · Summithouse'],
            [
                'role_title' => 'Production Scheduler crew 1 · Elena Horvat Summithouse · Summithouse',
                'shift_name' => 'open',
                'hourly_rate' => 3113.00,
                'hired_on' => '2026-12-26',
                'overtime_ok' => true,
                'language_name' => 'Elena Horvat Summithouse'
            ]
        );
        ProductionSchedulerCrew::query()->updateOrCreate(
            ['role_title' => 'Production Scheduler crew 2 · Jonas Silva Summithouse · Summithouse'],
            [
                'role_title' => 'Production Scheduler crew 2 · Jonas Silva Summithouse · Summithouse',
                'shift_name' => 'mid',
                'hourly_rate' => 3137.00,
                'hired_on' => '2026-12-27',
                'overtime_ok' => false,
                'language_name' => 'Jonas Silva Summithouse'
            ]
        );
        ProductionSchedulerCrew::query()->updateOrCreate(
            ['role_title' => 'Production Scheduler crew 3 · Ines Horvat Summithouse · Summithouse'],
            [
                'role_title' => 'Production Scheduler crew 3 · Ines Horvat Summithouse · Summithouse',
                'shift_name' => 'close',
                'hourly_rate' => 3161.00,
                'hired_on' => '2026-12-01',
                'overtime_ok' => true,
                'language_name' => 'Ines Horvat Summithouse'
            ]
        );
        ProductionSchedulerCrew::query()->updateOrCreate(
            ['role_title' => 'Production Scheduler crew 4 · Hugo Silva Summithouse · Summithouse'],
            [
                'role_title' => 'Production Scheduler crew 4 · Hugo Silva Summithouse · Summithouse',
                'shift_name' => 'night',
                'hourly_rate' => 3185.00,
                'hired_on' => '2026-12-02',
                'overtime_ok' => false,
                'language_name' => 'Hugo Silva Summithouse'
            ]
        );
        ProductionSchedulerSupply::query()->updateOrCreate(
            ['item_name' => 'Production Scheduler supply 1 · Greta Horvat Summithouse · Summithouse'],
            [
                'item_name' => 'Production Scheduler supply 1 · Greta Horvat Summithouse · Summithouse',
                'sku_code' => 'Oslo Supplier SKU 1',
                'last_cost' => 3124.00,
                'lead_days' => 72,
                'next_delivery' => '2026-12-26',
                'quality_ok' => true
            ]
        );
        ProductionSchedulerSupply::query()->updateOrCreate(
            ['item_name' => 'Production Scheduler supply 2 · Luca Silva Summithouse · Summithouse'],
            [
                'item_name' => 'Production Scheduler supply 2 · Luca Silva Summithouse · Summithouse',
                'sku_code' => 'Oslo Supplier SKU 2',
                'last_cost' => 3148.00,
                'lead_days' => 77,
                'next_delivery' => '2026-12-27',
                'quality_ok' => false
            ]
        );
        ProductionSchedulerSupply::query()->updateOrCreate(
            ['item_name' => 'Production Scheduler supply 3 · Freya Horvat Summithouse · Summithouse'],
            [
                'item_name' => 'Production Scheduler supply 3 · Freya Horvat Summithouse · Summithouse',
                'sku_code' => 'Oslo Supplier SKU 3',
                'last_cost' => 3172.00,
                'lead_days' => 82,
                'next_delivery' => '2026-12-01',
                'quality_ok' => true
            ]
        );
        ProductionSchedulerSupply::query()->updateOrCreate(
            ['item_name' => 'Production Scheduler supply 4 · Mateo Silva Summithouse · Summithouse'],
            [
                'item_name' => 'Production Scheduler supply 4 · Mateo Silva Summithouse · Summithouse',
                'sku_code' => 'Oslo Supplier SKU 4',
                'last_cost' => 3196.00,
                'lead_days' => 87,
                'next_delivery' => '2026-12-02',
                'quality_ok' => false
            ]
        );
        ProductionSchedulerDiary::query()->updateOrCreate(
            ['location_name' => 'Production Scheduler diary 1 · Clara Horvat Summithouse · Summithouse'],
            [
                'location_name' => 'Production Scheduler diary 1 · Clara Horvat Summithouse · Summithouse',
                'witness_name' => 'Clara Horvat Summithouse',
                'minutes_spent' => 72,
                'cost_impact' => 3135.00,
                'happened_on' => '2026-12-26',
                'happened_at' => '2026-12-26 08:15:00'
            ]
        );
        ProductionSchedulerDiary::query()->updateOrCreate(
            ['location_name' => 'Production Scheduler diary 2 · Soren Silva Summithouse · Summithouse'],
            [
                'location_name' => 'Production Scheduler diary 2 · Soren Silva Summithouse · Summithouse',
                'witness_name' => 'Soren Silva Summithouse',
                'minutes_spent' => 77,
                'cost_impact' => 3159.00,
                'happened_on' => '2026-12-27',
                'happened_at' => '2026-12-27 09:15:00'
            ]
        );
        ProductionSchedulerDiary::query()->updateOrCreate(
            ['location_name' => 'Production Scheduler diary 3 · Petra Horvat Summithouse · Summithouse'],
            [
                'location_name' => 'Production Scheduler diary 3 · Petra Horvat Summithouse · Summithouse',
                'witness_name' => 'Petra Horvat Summithouse',
                'minutes_spent' => 82,
                'cost_impact' => 3183.00,
                'happened_on' => '2026-12-01',
                'happened_at' => '2026-12-01 10:15:00'
            ]
        );
        ProductionSchedulerDiary::query()->updateOrCreate(
            ['location_name' => 'Production Scheduler diary 4 · Nolan Silva Summithouse · Summithouse'],
            [
                'location_name' => 'Production Scheduler diary 4 · Nolan Silva Summithouse · Summithouse',
                'witness_name' => 'Nolan Silva Summithouse',
                'minutes_spent' => 87,
                'cost_impact' => 3207.00,
                'happened_on' => '2026-12-02',
                'happened_at' => '2026-12-02 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'production-scheduler-open'],
            [
                'title' => 'How Summithouse opens Production Scheduler',
                'excerpt' => 'For manufacturing in Oslo, Summithouse uses Production Scheduler instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Summithouse in Oslo runs Production Scheduler from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'production-scheduler-monday'],
            [
                'title' => 'Production Scheduler Monday checklist',
                'category' => 'manufacturing',
                'body' => 'Open Production Scheduler, then Money · Summithouse, then Diary · Summithouse. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
