<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ClientPortalTransportRecord;
use App\Models\ClientPortalTransportParty;
use App\Models\ClientPortalTransportCash;
use App\Models\ClientPortalTransportCrew;
use App\Models\ClientPortalTransportSupply;
use App\Models\ClientPortalTransportDiary;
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
                'name' => 'Goldenline Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4400000473',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@client-portal-transport.test'],
            [
                'name' => 'Elena Keller Goldenline',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+44000004731',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@client-portal-transport.test'],
            [
                'name' => 'Jonas Lind Goldenline',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+44000004732',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Goldenline',
            'legal_name' => 'Goldenline Client Portal Transport',
            'tagline' => 'Client Portal Transport in London',
            'brand_color' => '#7c2d12',
            'logo_path' => 'brand/logo.svg',
            'country' => 'United Kingdom',
            'city' => 'London',
            'currency' => 'GBP',
            'address' => '573 High Street, London, United Kingdom',
            'timezone' => 'Europe/London',
            'locale' => 'en_GB',
            'company_phone' => '+4400000473',
            'company_email' => 'hello@client-portal-transport.test',
            'whatsapp' => '4400000473',
            'service_area' => 'London, United Kingdom',
            'tax_name' => 'VAT',
            'tax_rate' => '20',
            'invoice_prefix' => 'GOLD-0473',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ClientPortalTransportRecord::query()->updateOrCreate(
            ['unit_code' => 'Client Portal Transport record 1 · Elena Keller Goldenline · Goldenline'],
            [
                'unit_code' => 'Client Portal Transport record 1 · Elena Keller Goldenline · Goldenline',
                'plate_no' => 'London Plate 1',
                'delivered' => true,
                'owner_name' => 'Elena Keller Goldenline',
                'due_on' => '2026-12-15',
                'external_ref' => 'London External reference 1'
            ]
        );
        ClientPortalTransportRecord::query()->updateOrCreate(
            ['unit_code' => 'Client Portal Transport record 2 · Jonas Lind Goldenline · Goldenline'],
            [
                'unit_code' => 'Client Portal Transport record 2 · Jonas Lind Goldenline · Goldenline',
                'plate_no' => 'London Plate 2',
                'delivered' => false,
                'owner_name' => 'Jonas Lind Goldenline',
                'due_on' => '2026-12-16',
                'external_ref' => 'London External reference 2'
            ]
        );
        ClientPortalTransportRecord::query()->updateOrCreate(
            ['unit_code' => 'Client Portal Transport record 3 · Ines Keller Goldenline · Goldenline'],
            [
                'unit_code' => 'Client Portal Transport record 3 · Ines Keller Goldenline · Goldenline',
                'plate_no' => 'London Plate 3',
                'delivered' => true,
                'owner_name' => 'Ines Keller Goldenline',
                'due_on' => '2026-12-17',
                'external_ref' => 'London External reference 3'
            ]
        );
        ClientPortalTransportRecord::query()->updateOrCreate(
            ['unit_code' => 'Client Portal Transport record 4 · Hugo Lind Goldenline · Goldenline'],
            [
                'unit_code' => 'Client Portal Transport record 4 · Hugo Lind Goldenline · Goldenline',
                'plate_no' => 'London Plate 4',
                'delivered' => false,
                'owner_name' => 'Hugo Lind Goldenline',
                'due_on' => '2026-12-18',
                'external_ref' => 'London External reference 4'
            ]
        );
        ClientPortalTransportParty::query()->updateOrCreate(
            ['account_name' => 'Client Portal Transport party 1 · Greta Keller Goldenline · Goldenline'],
            [
                'account_name' => 'Client Portal Transport party 1 · Greta Keller Goldenline · Goldenline',
                'contact_name' => 'Greta Keller Goldenline',
                'credit_ok' => true,
                'opened_on' => '2026-12-15',
                'due_on' => '2026-12-15',
                'window_start' => '2026-12-15 08:15:00'
            ]
        );
        ClientPortalTransportParty::query()->updateOrCreate(
            ['account_name' => 'Client Portal Transport party 2 · Luca Lind Goldenline · Goldenline'],
            [
                'account_name' => 'Client Portal Transport party 2 · Luca Lind Goldenline · Goldenline',
                'contact_name' => 'Luca Lind Goldenline',
                'credit_ok' => false,
                'opened_on' => '2026-12-16',
                'due_on' => '2026-12-16',
                'window_start' => '2026-12-16 09:15:00'
            ]
        );
        ClientPortalTransportParty::query()->updateOrCreate(
            ['account_name' => 'Client Portal Transport party 3 · Freya Keller Goldenline · Goldenline'],
            [
                'account_name' => 'Client Portal Transport party 3 · Freya Keller Goldenline · Goldenline',
                'contact_name' => 'Freya Keller Goldenline',
                'credit_ok' => true,
                'opened_on' => '2026-12-17',
                'due_on' => '2026-12-17',
                'window_start' => '2026-12-17 10:15:00'
            ]
        );
        ClientPortalTransportParty::query()->updateOrCreate(
            ['account_name' => 'Client Portal Transport party 4 · Mateo Lind Goldenline · Goldenline'],
            [
                'account_name' => 'Client Portal Transport party 4 · Mateo Lind Goldenline · Goldenline',
                'contact_name' => 'Mateo Lind Goldenline',
                'credit_ok' => false,
                'opened_on' => '2026-12-18',
                'due_on' => '2026-12-18',
                'window_start' => '2026-12-18 11:15:00'
            ]
        );
        ClientPortalTransportCash::query()->updateOrCreate(
            ['money_title' => 'Client Portal Transport cash 1 · Clara Keller Goldenline · Goldenline'],
            [
                'money_title' => 'Client Portal Transport cash 1 · Clara Keller Goldenline · Goldenline',
                'payer_name' => 'Clara Keller Goldenline',
                'issued_on' => '2026-12-15',
                'receipt_sent' => true,
                'currency_code' => 'London Currency 1',
                'money_note' => 'Client Portal Transport cash 1 · Clara Keller Goldenline · Goldenline is a transport row for Goldenline in London, United Kingdom. The amount on this row is 4249.00 GBP. It belongs on the Money · Goldenline book and is not reused by another application.'
            ]
        );
        ClientPortalTransportCash::query()->updateOrCreate(
            ['money_title' => 'Client Portal Transport cash 2 · Soren Lind Goldenline · Goldenline'],
            [
                'money_title' => 'Client Portal Transport cash 2 · Soren Lind Goldenline · Goldenline',
                'payer_name' => 'Soren Lind Goldenline',
                'issued_on' => '2026-12-16',
                'receipt_sent' => false,
                'currency_code' => 'London Currency 2',
                'money_note' => 'Client Portal Transport cash 2 · Soren Lind Goldenline · Goldenline is a transport row for Goldenline in London, United Kingdom. The amount on this row is 4273.00 GBP. It belongs on the Money · Goldenline book and is not reused by another application.'
            ]
        );
        ClientPortalTransportCash::query()->updateOrCreate(
            ['money_title' => 'Client Portal Transport cash 3 · Petra Keller Goldenline · Goldenline'],
            [
                'money_title' => 'Client Portal Transport cash 3 · Petra Keller Goldenline · Goldenline',
                'payer_name' => 'Petra Keller Goldenline',
                'issued_on' => '2026-12-17',
                'receipt_sent' => true,
                'currency_code' => 'London Currency 3',
                'money_note' => 'Client Portal Transport cash 3 · Petra Keller Goldenline · Goldenline is a transport row for Goldenline in London, United Kingdom. The amount on this row is 4297.00 GBP. It belongs on the Money · Goldenline book and is not reused by another application.'
            ]
        );
        ClientPortalTransportCash::query()->updateOrCreate(
            ['money_title' => 'Client Portal Transport cash 4 · Nolan Lind Goldenline · Goldenline'],
            [
                'money_title' => 'Client Portal Transport cash 4 · Nolan Lind Goldenline · Goldenline',
                'payer_name' => 'Nolan Lind Goldenline',
                'issued_on' => '2026-12-18',
                'receipt_sent' => false,
                'currency_code' => 'London Currency 4',
                'money_note' => 'Client Portal Transport cash 4 · Nolan Lind Goldenline · Goldenline is a transport row for Goldenline in London, United Kingdom. The amount on this row is 4321.00 GBP. It belongs on the Money · Goldenline book and is not reused by another application.'
            ]
        );
        ClientPortalTransportCrew::query()->updateOrCreate(
            ['crew_name' => 'Client Portal Transport crew 1 · Elena Keller Goldenline · Goldenline'],
            [
                'crew_name' => 'Client Portal Transport crew 1 · Elena Keller Goldenline · Goldenline',
                'role_title' => 'London Role title 1',
                'hourly_rate' => 4260.00,
                'hours_week' => 25,
                'review_on' => '2026-12-15',
                'crew_note' => 'Client Portal Transport crew 1 · Elena Keller Goldenline · Goldenline is a transport row for Goldenline in London, United Kingdom. The amount on this row is 4260.00 GBP. It belongs on the Crew · London book and is not reused by another application.'
            ]
        );
        ClientPortalTransportCrew::query()->updateOrCreate(
            ['crew_name' => 'Client Portal Transport crew 2 · Jonas Lind Goldenline · Goldenline'],
            [
                'crew_name' => 'Client Portal Transport crew 2 · Jonas Lind Goldenline · Goldenline',
                'role_title' => 'London Role title 2',
                'hourly_rate' => 4284.00,
                'hours_week' => 30,
                'review_on' => '2026-12-16',
                'crew_note' => 'Client Portal Transport crew 2 · Jonas Lind Goldenline · Goldenline is a transport row for Goldenline in London, United Kingdom. The amount on this row is 4284.00 GBP. It belongs on the Crew · London book and is not reused by another application.'
            ]
        );
        ClientPortalTransportCrew::query()->updateOrCreate(
            ['crew_name' => 'Client Portal Transport crew 3 · Ines Keller Goldenline · Goldenline'],
            [
                'crew_name' => 'Client Portal Transport crew 3 · Ines Keller Goldenline · Goldenline',
                'role_title' => 'London Role title 3',
                'hourly_rate' => 4308.00,
                'hours_week' => 35,
                'review_on' => '2026-12-17',
                'crew_note' => 'Client Portal Transport crew 3 · Ines Keller Goldenline · Goldenline is a transport row for Goldenline in London, United Kingdom. The amount on this row is 4308.00 GBP. It belongs on the Crew · London book and is not reused by another application.'
            ]
        );
        ClientPortalTransportCrew::query()->updateOrCreate(
            ['crew_name' => 'Client Portal Transport crew 4 · Hugo Lind Goldenline · Goldenline'],
            [
                'crew_name' => 'Client Portal Transport crew 4 · Hugo Lind Goldenline · Goldenline',
                'role_title' => 'London Role title 4',
                'hourly_rate' => 4332.00,
                'hours_week' => 40,
                'review_on' => '2026-12-18',
                'crew_note' => 'Client Portal Transport crew 4 · Hugo Lind Goldenline · Goldenline is a transport row for Goldenline in London, United Kingdom. The amount on this row is 4332.00 GBP. It belongs on the Crew · London book and is not reused by another application.'
            ]
        );
        ClientPortalTransportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Client Portal Transport supply 1 · Greta Keller Goldenline · Goldenline'],
            [
                'supplier_name' => 'Client Portal Transport supply 1 · Greta Keller Goldenline · Goldenline',
                'item_name' => 'Greta Keller Goldenline',
                'last_cost' => 4271.00,
                'lead_days' => 25,
                'contract_until' => '2026-12-15',
                'currency_code' => 'London Currency 1'
            ]
        );
        ClientPortalTransportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Client Portal Transport supply 2 · Luca Lind Goldenline · Goldenline'],
            [
                'supplier_name' => 'Client Portal Transport supply 2 · Luca Lind Goldenline · Goldenline',
                'item_name' => 'Luca Lind Goldenline',
                'last_cost' => 4295.00,
                'lead_days' => 30,
                'contract_until' => '2026-12-16',
                'currency_code' => 'London Currency 2'
            ]
        );
        ClientPortalTransportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Client Portal Transport supply 3 · Freya Keller Goldenline · Goldenline'],
            [
                'supplier_name' => 'Client Portal Transport supply 3 · Freya Keller Goldenline · Goldenline',
                'item_name' => 'Freya Keller Goldenline',
                'last_cost' => 4319.00,
                'lead_days' => 35,
                'contract_until' => '2026-12-17',
                'currency_code' => 'London Currency 3'
            ]
        );
        ClientPortalTransportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Client Portal Transport supply 4 · Mateo Lind Goldenline · Goldenline'],
            [
                'supplier_name' => 'Client Portal Transport supply 4 · Mateo Lind Goldenline · Goldenline',
                'item_name' => 'Mateo Lind Goldenline',
                'last_cost' => 4343.00,
                'lead_days' => 40,
                'contract_until' => '2026-12-18',
                'currency_code' => 'London Currency 4'
            ]
        );
        ClientPortalTransportDiary::query()->updateOrCreate(
            ['entry_title' => 'Client Portal Transport diary 1 · Clara Keller Goldenline · Goldenline'],
            [
                'entry_title' => 'Client Portal Transport diary 1 · Clara Keller Goldenline · Goldenline',
                'happened_on' => '2026-12-15',
                'follow_up_on' => '2026-12-15',
                'closed_flag' => true,
                'entry_body' => 'Client Portal Transport diary 1 · Clara Keller Goldenline · Goldenline is a transport row for Goldenline in London, United Kingdom. The amount on this row is 4282.00 GBP. It belongs on the Diary · Goldenline book and is not reused by another application.',
                'severity' => 'info'
            ]
        );
        ClientPortalTransportDiary::query()->updateOrCreate(
            ['entry_title' => 'Client Portal Transport diary 2 · Soren Lind Goldenline · Goldenline'],
            [
                'entry_title' => 'Client Portal Transport diary 2 · Soren Lind Goldenline · Goldenline',
                'happened_on' => '2026-12-16',
                'follow_up_on' => '2026-12-16',
                'closed_flag' => false,
                'entry_body' => 'Client Portal Transport diary 2 · Soren Lind Goldenline · Goldenline is a transport row for Goldenline in London, United Kingdom. The amount on this row is 4306.00 GBP. It belongs on the Diary · Goldenline book and is not reused by another application.',
                'severity' => 'watch'
            ]
        );
        ClientPortalTransportDiary::query()->updateOrCreate(
            ['entry_title' => 'Client Portal Transport diary 3 · Petra Keller Goldenline · Goldenline'],
            [
                'entry_title' => 'Client Portal Transport diary 3 · Petra Keller Goldenline · Goldenline',
                'happened_on' => '2026-12-17',
                'follow_up_on' => '2026-12-17',
                'closed_flag' => true,
                'entry_body' => 'Client Portal Transport diary 3 · Petra Keller Goldenline · Goldenline is a transport row for Goldenline in London, United Kingdom. The amount on this row is 4330.00 GBP. It belongs on the Diary · Goldenline book and is not reused by another application.',
                'severity' => 'act'
            ]
        );
        ClientPortalTransportDiary::query()->updateOrCreate(
            ['entry_title' => 'Client Portal Transport diary 4 · Nolan Lind Goldenline · Goldenline'],
            [
                'entry_title' => 'Client Portal Transport diary 4 · Nolan Lind Goldenline · Goldenline',
                'happened_on' => '2026-12-18',
                'follow_up_on' => '2026-12-18',
                'closed_flag' => false,
                'entry_body' => 'Client Portal Transport diary 4 · Nolan Lind Goldenline · Goldenline is a transport row for Goldenline in London, United Kingdom. The amount on this row is 4354.00 GBP. It belongs on the Diary · Goldenline book and is not reused by another application.',
                'severity' => 'stop'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'client-portal-transport-open'],
            [
                'title' => 'How Goldenline opens Client Portal Transport',
                'excerpt' => 'Client Portal Transport is the operating desk Goldenline uses in London for transport work: customers, stock, money, and the people on the fleet.',
                'body' => 'Goldenline in London runs Client Portal Transport from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'client-portal-transport-monday'],
            [
                'title' => 'Client Portal Transport Monday checklist',
                'category' => 'transport',
                'body' => 'Open Client Portal Transport, then Money · Goldenline, then Diary · Goldenline. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
