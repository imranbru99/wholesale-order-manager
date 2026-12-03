<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WholesaleOrderManagerRecord;
use App\Models\WholesaleOrderManagerParty;
use App\Models\WholesaleOrderManagerCash;
use App\Models\WholesaleOrderManagerCrew;
use App\Models\WholesaleOrderManagerSupply;
use App\Models\WholesaleOrderManagerDiary;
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
                'name' => 'Elmbarn Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6100000781',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@wholesale-order-manager.test'],
            [
                'name' => 'Elena Berg Elmbarn',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+61000007811',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@wholesale-order-manager.test'],
            [
                'name' => 'Jonas Rossi Elmbarn',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+61000007812',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Elmbarn',
            'legal_name' => 'Elmbarn Wholesale Order Manager',
            'tagline' => 'Wholesale Order Manager in Sydney',
            'brand_color' => '#1e3a8a',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Australia',
            'city' => 'Sydney',
            'currency' => 'AUD',
            'address' => '881 George Street, Sydney, Australia',
            'timezone' => 'Australia/Sydney',
            'locale' => 'en_AU',
            'company_phone' => '+6100000781',
            'company_email' => 'hello@wholesale-order-manager.test',
            'whatsapp' => '6100000781',
            'service_area' => 'Sydney, Australia',
            'tax_name' => 'GST',
            'tax_rate' => '10',
            'invoice_prefix' => 'ELMB-0781',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                WholesaleOrderManagerRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale Order Manager record 1 · Elena Berg Elmbarn · Elmbarn'],
            [
                'order_no' => 'Wholesale Order Manager record 1 · Elena Berg Elmbarn · Elmbarn',
                'account_name' => 'Elena Berg Elmbarn',
                'priority_band' => 'low',
                'location_name' => 'Elena Berg Elmbarn',
                'window_start' => '2026-12-26 08:15:00',
                'renewal_on' => '2026-12-26'
            ]
        );
        WholesaleOrderManagerRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale Order Manager record 2 · Jonas Rossi Elmbarn · Elmbarn'],
            [
                'order_no' => 'Wholesale Order Manager record 2 · Jonas Rossi Elmbarn · Elmbarn',
                'account_name' => 'Jonas Rossi Elmbarn',
                'priority_band' => 'normal',
                'location_name' => 'Jonas Rossi Elmbarn',
                'window_start' => '2026-12-27 09:15:00',
                'renewal_on' => '2026-12-27'
            ]
        );
        WholesaleOrderManagerRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale Order Manager record 3 · Ines Berg Elmbarn · Elmbarn'],
            [
                'order_no' => 'Wholesale Order Manager record 3 · Ines Berg Elmbarn · Elmbarn',
                'account_name' => 'Ines Berg Elmbarn',
                'priority_band' => 'high',
                'location_name' => 'Ines Berg Elmbarn',
                'window_start' => '2026-12-01 10:15:00',
                'renewal_on' => '2026-12-01'
            ]
        );
        WholesaleOrderManagerRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale Order Manager record 4 · Hugo Rossi Elmbarn · Elmbarn'],
            [
                'order_no' => 'Wholesale Order Manager record 4 · Hugo Rossi Elmbarn · Elmbarn',
                'account_name' => 'Hugo Rossi Elmbarn',
                'priority_band' => 'urgent',
                'location_name' => 'Hugo Rossi Elmbarn',
                'window_start' => '2026-12-02 11:15:00',
                'renewal_on' => '2026-12-02'
            ]
        );
        WholesaleOrderManagerParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Order Manager party 1 · Greta Berg Elmbarn · Elmbarn'],
            [
                'account_name' => 'Wholesale Order Manager party 1 · Greta Berg Elmbarn · Elmbarn',
                'contact_name' => 'Greta Berg Elmbarn',
                'priority_band' => 'low',
                'money_amount' => 490.00,
                'window_end' => '2026-12-26 08:15:00',
                'sequence_no' => 63
            ]
        );
        WholesaleOrderManagerParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Order Manager party 2 · Luca Rossi Elmbarn · Elmbarn'],
            [
                'account_name' => 'Wholesale Order Manager party 2 · Luca Rossi Elmbarn · Elmbarn',
                'contact_name' => 'Luca Rossi Elmbarn',
                'priority_band' => 'normal',
                'money_amount' => 514.00,
                'window_end' => '2026-12-27 09:15:00',
                'sequence_no' => 68
            ]
        );
        WholesaleOrderManagerParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Order Manager party 3 · Freya Berg Elmbarn · Elmbarn'],
            [
                'account_name' => 'Wholesale Order Manager party 3 · Freya Berg Elmbarn · Elmbarn',
                'contact_name' => 'Freya Berg Elmbarn',
                'priority_band' => 'high',
                'money_amount' => 538.00,
                'window_end' => '2026-12-01 10:15:00',
                'sequence_no' => 73
            ]
        );
        WholesaleOrderManagerParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Order Manager party 4 · Mateo Rossi Elmbarn · Elmbarn'],
            [
                'account_name' => 'Wholesale Order Manager party 4 · Mateo Rossi Elmbarn · Elmbarn',
                'contact_name' => 'Mateo Rossi Elmbarn',
                'priority_band' => 'urgent',
                'money_amount' => 562.00,
                'window_end' => '2026-12-02 11:15:00',
                'sequence_no' => 78
            ]
        );
        WholesaleOrderManagerCash::query()->updateOrCreate(
            ['reference_code' => 'Wholesale Order Manager cash 1 · Clara Berg Elmbarn · Elmbarn'],
            [
                'reference_code' => 'Wholesale Order Manager cash 1 · Clara Berg Elmbarn · Elmbarn',
                'late_fee' => 501.00,
                'money_note' => 'Wholesale Order Manager cash 1 · Clara Berg Elmbarn · Elmbarn is a wholesale row for Elmbarn in Sydney, Australia. The amount on this row is 501.00 AUD. It belongs on the Money · Elmbarn book and is not reused by another application.',
                'issued_on' => '2026-12-26',
                'net_amount' => 501.00,
                'tax_amount' => 501.00
            ]
        );
        WholesaleOrderManagerCash::query()->updateOrCreate(
            ['reference_code' => 'Wholesale Order Manager cash 2 · Soren Rossi Elmbarn · Elmbarn'],
            [
                'reference_code' => 'Wholesale Order Manager cash 2 · Soren Rossi Elmbarn · Elmbarn',
                'late_fee' => 525.00,
                'money_note' => 'Wholesale Order Manager cash 2 · Soren Rossi Elmbarn · Elmbarn is a wholesale row for Elmbarn in Sydney, Australia. The amount on this row is 525.00 AUD. It belongs on the Money · Elmbarn book and is not reused by another application.',
                'issued_on' => '2026-12-27',
                'net_amount' => 525.00,
                'tax_amount' => 525.00
            ]
        );
        WholesaleOrderManagerCash::query()->updateOrCreate(
            ['reference_code' => 'Wholesale Order Manager cash 3 · Petra Berg Elmbarn · Elmbarn'],
            [
                'reference_code' => 'Wholesale Order Manager cash 3 · Petra Berg Elmbarn · Elmbarn',
                'late_fee' => 549.00,
                'money_note' => 'Wholesale Order Manager cash 3 · Petra Berg Elmbarn · Elmbarn is a wholesale row for Elmbarn in Sydney, Australia. The amount on this row is 549.00 AUD. It belongs on the Money · Elmbarn book and is not reused by another application.',
                'issued_on' => '2026-12-01',
                'net_amount' => 549.00,
                'tax_amount' => 549.00
            ]
        );
        WholesaleOrderManagerCash::query()->updateOrCreate(
            ['reference_code' => 'Wholesale Order Manager cash 4 · Nolan Rossi Elmbarn · Elmbarn'],
            [
                'reference_code' => 'Wholesale Order Manager cash 4 · Nolan Rossi Elmbarn · Elmbarn',
                'late_fee' => 573.00,
                'money_note' => 'Wholesale Order Manager cash 4 · Nolan Rossi Elmbarn · Elmbarn is a wholesale row for Elmbarn in Sydney, Australia. The amount on this row is 573.00 AUD. It belongs on the Money · Elmbarn book and is not reused by another application.',
                'issued_on' => '2026-12-02',
                'net_amount' => 573.00,
                'tax_amount' => 573.00
            ]
        );
        WholesaleOrderManagerCrew::query()->updateOrCreate(
            ['phone_no' => 'Wholesale Order Manager crew 1 · Elena Berg Elmbarn · Elmbarn'],
            [
                'phone_no' => 'Wholesale Order Manager crew 1 · Elena Berg Elmbarn · Elmbarn',
                'hours_week' => 63,
                'active_crew' => true,
                'crew_note' => 'Wholesale Order Manager crew 1 · Elena Berg Elmbarn · Elmbarn is a wholesale row for Elmbarn in Sydney, Australia. The amount on this row is 512.00 AUD. It belongs on the Crew · Sydney book and is not reused by another application.',
                'emergency_name' => 'Elena Berg Elmbarn',
                'shift_name' => 'open'
            ]
        );
        WholesaleOrderManagerCrew::query()->updateOrCreate(
            ['phone_no' => 'Wholesale Order Manager crew 2 · Jonas Rossi Elmbarn · Elmbarn'],
            [
                'phone_no' => 'Wholesale Order Manager crew 2 · Jonas Rossi Elmbarn · Elmbarn',
                'hours_week' => 68,
                'active_crew' => false,
                'crew_note' => 'Wholesale Order Manager crew 2 · Jonas Rossi Elmbarn · Elmbarn is a wholesale row for Elmbarn in Sydney, Australia. The amount on this row is 536.00 AUD. It belongs on the Crew · Sydney book and is not reused by another application.',
                'emergency_name' => 'Jonas Rossi Elmbarn',
                'shift_name' => 'mid'
            ]
        );
        WholesaleOrderManagerCrew::query()->updateOrCreate(
            ['phone_no' => 'Wholesale Order Manager crew 3 · Ines Berg Elmbarn · Elmbarn'],
            [
                'phone_no' => 'Wholesale Order Manager crew 3 · Ines Berg Elmbarn · Elmbarn',
                'hours_week' => 73,
                'active_crew' => true,
                'crew_note' => 'Wholesale Order Manager crew 3 · Ines Berg Elmbarn · Elmbarn is a wholesale row for Elmbarn in Sydney, Australia. The amount on this row is 560.00 AUD. It belongs on the Crew · Sydney book and is not reused by another application.',
                'emergency_name' => 'Ines Berg Elmbarn',
                'shift_name' => 'close'
            ]
        );
        WholesaleOrderManagerCrew::query()->updateOrCreate(
            ['phone_no' => 'Wholesale Order Manager crew 4 · Hugo Rossi Elmbarn · Elmbarn'],
            [
                'phone_no' => 'Wholesale Order Manager crew 4 · Hugo Rossi Elmbarn · Elmbarn',
                'hours_week' => 78,
                'active_crew' => false,
                'crew_note' => 'Wholesale Order Manager crew 4 · Hugo Rossi Elmbarn · Elmbarn is a wholesale row for Elmbarn in Sydney, Australia. The amount on this row is 584.00 AUD. It belongs on the Crew · Sydney book and is not reused by another application.',
                'emergency_name' => 'Hugo Rossi Elmbarn',
                'shift_name' => 'night'
            ]
        );
        WholesaleOrderManagerSupply::query()->updateOrCreate(
            ['sku_code' => 'Wholesale Order Manager supply 1 · Greta Berg Elmbarn · Elmbarn'],
            [
                'sku_code' => 'Wholesale Order Manager supply 1 · Greta Berg Elmbarn · Elmbarn',
                'last_cost' => 523.00,
                'contact_name' => 'Greta Berg Elmbarn',
                'contract_until' => '2026-12-26',
                'quality_ok' => true,
                'supply_note' => 'Wholesale Order Manager supply 1 · Greta Berg Elmbarn · Elmbarn is a wholesale row for Elmbarn in Sydney, Australia. The amount on this row is 523.00 AUD. It belongs on the Suppliers · Wholesale Order Manager book and is not reused by another application.'
            ]
        );
        WholesaleOrderManagerSupply::query()->updateOrCreate(
            ['sku_code' => 'Wholesale Order Manager supply 2 · Luca Rossi Elmbarn · Elmbarn'],
            [
                'sku_code' => 'Wholesale Order Manager supply 2 · Luca Rossi Elmbarn · Elmbarn',
                'last_cost' => 547.00,
                'contact_name' => 'Luca Rossi Elmbarn',
                'contract_until' => '2026-12-27',
                'quality_ok' => false,
                'supply_note' => 'Wholesale Order Manager supply 2 · Luca Rossi Elmbarn · Elmbarn is a wholesale row for Elmbarn in Sydney, Australia. The amount on this row is 547.00 AUD. It belongs on the Suppliers · Wholesale Order Manager book and is not reused by another application.'
            ]
        );
        WholesaleOrderManagerSupply::query()->updateOrCreate(
            ['sku_code' => 'Wholesale Order Manager supply 3 · Freya Berg Elmbarn · Elmbarn'],
            [
                'sku_code' => 'Wholesale Order Manager supply 3 · Freya Berg Elmbarn · Elmbarn',
                'last_cost' => 571.00,
                'contact_name' => 'Freya Berg Elmbarn',
                'contract_until' => '2026-12-01',
                'quality_ok' => true,
                'supply_note' => 'Wholesale Order Manager supply 3 · Freya Berg Elmbarn · Elmbarn is a wholesale row for Elmbarn in Sydney, Australia. The amount on this row is 571.00 AUD. It belongs on the Suppliers · Wholesale Order Manager book and is not reused by another application.'
            ]
        );
        WholesaleOrderManagerSupply::query()->updateOrCreate(
            ['sku_code' => 'Wholesale Order Manager supply 4 · Mateo Rossi Elmbarn · Elmbarn'],
            [
                'sku_code' => 'Wholesale Order Manager supply 4 · Mateo Rossi Elmbarn · Elmbarn',
                'last_cost' => 595.00,
                'contact_name' => 'Mateo Rossi Elmbarn',
                'contract_until' => '2026-12-02',
                'quality_ok' => false,
                'supply_note' => 'Wholesale Order Manager supply 4 · Mateo Rossi Elmbarn · Elmbarn is a wholesale row for Elmbarn in Sydney, Australia. The amount on this row is 595.00 AUD. It belongs on the Suppliers · Wholesale Order Manager book and is not reused by another application.'
            ]
        );
        WholesaleOrderManagerDiary::query()->updateOrCreate(
            ['next_step' => 'Wholesale Order Manager diary 1 · Clara Berg Elmbarn · Elmbarn'],
            [
                'next_step' => 'Wholesale Order Manager diary 1 · Clara Berg Elmbarn · Elmbarn',
                'happened_at' => '2026-12-26 08:15:00',
                'follow_up_on' => '2026-12-26',
                'closed_flag' => true,
                'minutes_spent' => 63,
                'public_flag' => true
            ]
        );
        WholesaleOrderManagerDiary::query()->updateOrCreate(
            ['next_step' => 'Wholesale Order Manager diary 2 · Soren Rossi Elmbarn · Elmbarn'],
            [
                'next_step' => 'Wholesale Order Manager diary 2 · Soren Rossi Elmbarn · Elmbarn',
                'happened_at' => '2026-12-27 09:15:00',
                'follow_up_on' => '2026-12-27',
                'closed_flag' => false,
                'minutes_spent' => 68,
                'public_flag' => false
            ]
        );
        WholesaleOrderManagerDiary::query()->updateOrCreate(
            ['next_step' => 'Wholesale Order Manager diary 3 · Petra Berg Elmbarn · Elmbarn'],
            [
                'next_step' => 'Wholesale Order Manager diary 3 · Petra Berg Elmbarn · Elmbarn',
                'happened_at' => '2026-12-01 10:15:00',
                'follow_up_on' => '2026-12-01',
                'closed_flag' => true,
                'minutes_spent' => 73,
                'public_flag' => true
            ]
        );
        WholesaleOrderManagerDiary::query()->updateOrCreate(
            ['next_step' => 'Wholesale Order Manager diary 4 · Nolan Rossi Elmbarn · Elmbarn'],
            [
                'next_step' => 'Wholesale Order Manager diary 4 · Nolan Rossi Elmbarn · Elmbarn',
                'happened_at' => '2026-12-02 11:15:00',
                'follow_up_on' => '2026-12-02',
                'closed_flag' => false,
                'minutes_spent' => 78,
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'wholesale-order-manager-open'],
            [
                'title' => 'How Elmbarn opens Wholesale Order Manager',
                'excerpt' => 'Open Elmbarn when the warehouse in Sydney needs Wholesale Order Manager handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Elmbarn in Sydney runs Wholesale Order Manager from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'wholesale-order-manager-monday'],
            [
                'title' => 'Wholesale Order Manager Monday checklist',
                'category' => 'wholesale',
                'body' => 'Open Wholesale Order Manager, then Money · Elmbarn, then Diary · Elmbarn. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
