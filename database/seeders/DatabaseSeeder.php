<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\BusinessImportRecord;
use App\Models\BusinessImportParty;
use App\Models\BusinessImportCash;
use App\Models\BusinessImportCrew;
use App\Models\BusinessImportSupply;
use App\Models\BusinessImportDiary;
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
                'name' => 'Swiftwest Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5500000975',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@business-import.test'],
            [
                'name' => 'Mateo Duarte Swiftwest',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+55000009751',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@business-import.test'],
            [
                'name' => 'Sofia Cunha Swiftwest',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+55000009752',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Swiftwest',
            'legal_name' => 'Swiftwest Business Import',
            'tagline' => 'Business Import in Sao Paulo',
            'brand_color' => '#9a3412',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Brazil',
            'city' => 'Sao Paulo',
            'currency' => 'BRL',
            'address' => '1075 Avenida Paulista, Sao Paulo, Brazil',
            'timezone' => 'America/Sao_Paulo',
            'locale' => 'pt_BR',
            'company_phone' => '+5500000975',
            'company_email' => 'hello@business-import.test',
            'whatsapp' => '5500000975',
            'service_area' => 'Sao Paulo, Brazil',
            'tax_name' => 'ICMS',
            'tax_rate' => '18',
            'invoice_prefix' => 'SWIF-0975',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                BusinessImportRecord::query()->updateOrCreate(
            ['job_title' => 'Business Import record 1 · Mateo Duarte Swiftwest · Swiftwest'],
            [
                'job_title' => 'Business Import record 1 · Mateo Duarte Swiftwest · Swiftwest',
                'booked_for' => '2026-12-04 08:15:00',
                'due_on' => '2026-12-04',
                'owner_name' => 'Mateo Duarte Swiftwest',
                'handler_name' => 'Mateo Duarte Swiftwest',
                'tax_amount' => 4165.00
            ]
        );
        BusinessImportRecord::query()->updateOrCreate(
            ['job_title' => 'Business Import record 2 · Sofia Cunha Swiftwest · Swiftwest'],
            [
                'job_title' => 'Business Import record 2 · Sofia Cunha Swiftwest · Swiftwest',
                'booked_for' => '2026-12-05 09:15:00',
                'due_on' => '2026-12-05',
                'owner_name' => 'Sofia Cunha Swiftwest',
                'handler_name' => 'Sofia Cunha Swiftwest',
                'tax_amount' => 4189.00
            ]
        );
        BusinessImportRecord::query()->updateOrCreate(
            ['job_title' => 'Business Import record 3 · Camila Duarte Swiftwest · Swiftwest'],
            [
                'job_title' => 'Business Import record 3 · Camila Duarte Swiftwest · Swiftwest',
                'booked_for' => '2026-12-06 10:15:00',
                'due_on' => '2026-12-06',
                'owner_name' => 'Camila Duarte Swiftwest',
                'handler_name' => 'Camila Duarte Swiftwest',
                'tax_amount' => 4213.00
            ]
        );
        BusinessImportRecord::query()->updateOrCreate(
            ['job_title' => 'Business Import record 4 · Andre Cunha Swiftwest · Swiftwest'],
            [
                'job_title' => 'Business Import record 4 · Andre Cunha Swiftwest · Swiftwest',
                'booked_for' => '2026-12-07 11:15:00',
                'due_on' => '2026-12-07',
                'owner_name' => 'Andre Cunha Swiftwest',
                'handler_name' => 'Andre Cunha Swiftwest',
                'tax_amount' => 4237.00
            ]
        );
        BusinessImportParty::query()->updateOrCreate(
            ['account_name' => 'Business Import party 1 · Lucia Duarte Swiftwest · Swiftwest'],
            [
                'account_name' => 'Business Import party 1 · Lucia Duarte Swiftwest · Swiftwest',
                'phone_no' => 'Sao Paulo Phone 1',
                'city_name' => 'Lucia Duarte Swiftwest',
                'quantity_count' => 77,
                'money_amount' => 4176.00,
                'window_start' => '2026-12-04 08:15:00'
            ]
        );
        BusinessImportParty::query()->updateOrCreate(
            ['account_name' => 'Business Import party 2 · Diego Cunha Swiftwest · Swiftwest'],
            [
                'account_name' => 'Business Import party 2 · Diego Cunha Swiftwest · Swiftwest',
                'phone_no' => 'Sao Paulo Phone 2',
                'city_name' => 'Diego Cunha Swiftwest',
                'quantity_count' => 82,
                'money_amount' => 4200.00,
                'window_start' => '2026-12-05 09:15:00'
            ]
        );
        BusinessImportParty::query()->updateOrCreate(
            ['account_name' => 'Business Import party 3 · Valentina Duarte Swiftwest · Swiftwest'],
            [
                'account_name' => 'Business Import party 3 · Valentina Duarte Swiftwest · Swiftwest',
                'phone_no' => 'Sao Paulo Phone 3',
                'city_name' => 'Valentina Duarte Swiftwest',
                'quantity_count' => 87,
                'money_amount' => 4224.00,
                'window_start' => '2026-12-06 10:15:00'
            ]
        );
        BusinessImportParty::query()->updateOrCreate(
            ['account_name' => 'Business Import party 4 · Noah Cunha Swiftwest · Swiftwest'],
            [
                'account_name' => 'Business Import party 4 · Noah Cunha Swiftwest · Swiftwest',
                'phone_no' => 'Sao Paulo Phone 4',
                'city_name' => 'Noah Cunha Swiftwest',
                'quantity_count' => 2,
                'money_amount' => 4248.00,
                'window_start' => '2026-12-07 11:15:00'
            ]
        );
        BusinessImportCash::query()->updateOrCreate(
            ['money_title' => 'Business Import cash 1 · Isabella Duarte Swiftwest · Swiftwest'],
            [
                'money_title' => 'Business Import cash 1 · Isabella Duarte Swiftwest · Swiftwest',
                'payer_name' => 'Isabella Duarte Swiftwest',
                'paid_amount' => 4187.00,
                'method_name' => 'cash',
                'chase_on' => '2026-12-04',
                'receipt_sent' => true
            ]
        );
        BusinessImportCash::query()->updateOrCreate(
            ['money_title' => 'Business Import cash 2 · Leo Cunha Swiftwest · Swiftwest'],
            [
                'money_title' => 'Business Import cash 2 · Leo Cunha Swiftwest · Swiftwest',
                'payer_name' => 'Leo Cunha Swiftwest',
                'paid_amount' => 4211.00,
                'method_name' => 'card',
                'chase_on' => '2026-12-05',
                'receipt_sent' => false
            ]
        );
        BusinessImportCash::query()->updateOrCreate(
            ['money_title' => 'Business Import cash 3 · Maya Duarte Swiftwest · Swiftwest'],
            [
                'money_title' => 'Business Import cash 3 · Maya Duarte Swiftwest · Swiftwest',
                'payer_name' => 'Maya Duarte Swiftwest',
                'paid_amount' => 4235.00,
                'method_name' => 'transfer',
                'chase_on' => '2026-12-06',
                'receipt_sent' => true
            ]
        );
        BusinessImportCash::query()->updateOrCreate(
            ['money_title' => 'Business Import cash 4 · Owen Cunha Swiftwest · Swiftwest'],
            [
                'money_title' => 'Business Import cash 4 · Owen Cunha Swiftwest · Swiftwest',
                'payer_name' => 'Owen Cunha Swiftwest',
                'paid_amount' => 4259.00,
                'method_name' => 'credit',
                'chase_on' => '2026-12-07',
                'receipt_sent' => false
            ]
        );
        BusinessImportCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Import crew 1 · Mateo Duarte Swiftwest · Swiftwest'],
            [
                'crew_name' => 'Business Import crew 1 · Mateo Duarte Swiftwest · Swiftwest',
                'role_title' => 'Sao Paulo Role title 1',
                'station_name' => 'Mateo Duarte Swiftwest',
                'skill_name' => 'Mateo Duarte Swiftwest',
                'review_on' => '2026-12-04',
                'language_name' => 'Mateo Duarte Swiftwest'
            ]
        );
        BusinessImportCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Import crew 2 · Sofia Cunha Swiftwest · Swiftwest'],
            [
                'crew_name' => 'Business Import crew 2 · Sofia Cunha Swiftwest · Swiftwest',
                'role_title' => 'Sao Paulo Role title 2',
                'station_name' => 'Sofia Cunha Swiftwest',
                'skill_name' => 'Sofia Cunha Swiftwest',
                'review_on' => '2026-12-05',
                'language_name' => 'Sofia Cunha Swiftwest'
            ]
        );
        BusinessImportCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Import crew 3 · Camila Duarte Swiftwest · Swiftwest'],
            [
                'crew_name' => 'Business Import crew 3 · Camila Duarte Swiftwest · Swiftwest',
                'role_title' => 'Sao Paulo Role title 3',
                'station_name' => 'Camila Duarte Swiftwest',
                'skill_name' => 'Camila Duarte Swiftwest',
                'review_on' => '2026-12-06',
                'language_name' => 'Camila Duarte Swiftwest'
            ]
        );
        BusinessImportCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Import crew 4 · Andre Cunha Swiftwest · Swiftwest'],
            [
                'crew_name' => 'Business Import crew 4 · Andre Cunha Swiftwest · Swiftwest',
                'role_title' => 'Sao Paulo Role title 4',
                'station_name' => 'Andre Cunha Swiftwest',
                'skill_name' => 'Andre Cunha Swiftwest',
                'review_on' => '2026-12-07',
                'language_name' => 'Andre Cunha Swiftwest'
            ]
        );
        BusinessImportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Import supply 1 · Lucia Duarte Swiftwest · Swiftwest'],
            [
                'supplier_name' => 'Business Import supply 1 · Lucia Duarte Swiftwest · Swiftwest',
                'sku_code' => 'Sao Paulo Supplier SKU 1',
                'pack_qty' => 77,
                'lead_days' => 77,
                'preferred' => true,
                'min_order' => 77
            ]
        );
        BusinessImportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Import supply 2 · Diego Cunha Swiftwest · Swiftwest'],
            [
                'supplier_name' => 'Business Import supply 2 · Diego Cunha Swiftwest · Swiftwest',
                'sku_code' => 'Sao Paulo Supplier SKU 2',
                'pack_qty' => 82,
                'lead_days' => 82,
                'preferred' => false,
                'min_order' => 82
            ]
        );
        BusinessImportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Import supply 3 · Valentina Duarte Swiftwest · Swiftwest'],
            [
                'supplier_name' => 'Business Import supply 3 · Valentina Duarte Swiftwest · Swiftwest',
                'sku_code' => 'Sao Paulo Supplier SKU 3',
                'pack_qty' => 87,
                'lead_days' => 87,
                'preferred' => true,
                'min_order' => 87
            ]
        );
        BusinessImportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Import supply 4 · Noah Cunha Swiftwest · Swiftwest'],
            [
                'supplier_name' => 'Business Import supply 4 · Noah Cunha Swiftwest · Swiftwest',
                'sku_code' => 'Sao Paulo Supplier SKU 4',
                'pack_qty' => 2,
                'lead_days' => 2,
                'preferred' => false,
                'min_order' => 2
            ]
        );
        BusinessImportDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Import diary 1 · Isabella Duarte Swiftwest · Swiftwest'],
            [
                'entry_title' => 'Business Import diary 1 · Isabella Duarte Swiftwest · Swiftwest',
                'happened_at' => '2026-12-04 08:15:00',
                'owner_name' => 'Isabella Duarte Swiftwest',
                'witness_name' => 'Isabella Duarte Swiftwest',
                'cost_impact' => 4220.00,
                'diary_note' => 'Business Import diary 1 · Isabella Duarte Swiftwest · Swiftwest is a local business row for Swiftwest in Sao Paulo, Brazil. The amount on this row is 4220.00 BRL. It belongs on the Diary · Swiftwest book and is not reused by another application.'
            ]
        );
        BusinessImportDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Import diary 2 · Leo Cunha Swiftwest · Swiftwest'],
            [
                'entry_title' => 'Business Import diary 2 · Leo Cunha Swiftwest · Swiftwest',
                'happened_at' => '2026-12-05 09:15:00',
                'owner_name' => 'Leo Cunha Swiftwest',
                'witness_name' => 'Leo Cunha Swiftwest',
                'cost_impact' => 4244.00,
                'diary_note' => 'Business Import diary 2 · Leo Cunha Swiftwest · Swiftwest is a local business row for Swiftwest in Sao Paulo, Brazil. The amount on this row is 4244.00 BRL. It belongs on the Diary · Swiftwest book and is not reused by another application.'
            ]
        );
        BusinessImportDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Import diary 3 · Maya Duarte Swiftwest · Swiftwest'],
            [
                'entry_title' => 'Business Import diary 3 · Maya Duarte Swiftwest · Swiftwest',
                'happened_at' => '2026-12-06 10:15:00',
                'owner_name' => 'Maya Duarte Swiftwest',
                'witness_name' => 'Maya Duarte Swiftwest',
                'cost_impact' => 4268.00,
                'diary_note' => 'Business Import diary 3 · Maya Duarte Swiftwest · Swiftwest is a local business row for Swiftwest in Sao Paulo, Brazil. The amount on this row is 4268.00 BRL. It belongs on the Diary · Swiftwest book and is not reused by another application.'
            ]
        );
        BusinessImportDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Import diary 4 · Owen Cunha Swiftwest · Swiftwest'],
            [
                'entry_title' => 'Business Import diary 4 · Owen Cunha Swiftwest · Swiftwest',
                'happened_at' => '2026-12-07 11:15:00',
                'owner_name' => 'Owen Cunha Swiftwest',
                'witness_name' => 'Owen Cunha Swiftwest',
                'cost_impact' => 4292.00,
                'diary_note' => 'Business Import diary 4 · Owen Cunha Swiftwest · Swiftwest is a local business row for Swiftwest in Sao Paulo, Brazil. The amount on this row is 4292.00 BRL. It belongs on the Diary · Swiftwest book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'business-import-open'],
            [
                'title' => 'How Swiftwest opens Business Import',
                'excerpt' => 'Swiftwest\'s Business Import is the local business record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Swiftwest in Sao Paulo runs Business Import from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'business-import-monday'],
            [
                'title' => 'Business Import Monday checklist',
                'category' => 'local business',
                'body' => 'Open Business Import, then Money · Swiftwest, then Diary · Swiftwest. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
