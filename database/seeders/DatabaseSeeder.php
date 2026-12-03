<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WholesaleTrainingRecord;
use App\Models\WholesaleTrainingParty;
use App\Models\WholesaleTrainingCash;
use App\Models\WholesaleTrainingCrew;
use App\Models\WholesaleTrainingSupply;
use App\Models\WholesaleTrainingDiary;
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
                'name' => 'Silverdock Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6000000822',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@wholesale-training.test'],
            [
                'name' => 'Hana Nguyen Silverdock',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+60000008221',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@wholesale-training.test'],
            [
                'name' => 'Kenji Tran Silverdock',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+60000008222',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Silverdock',
            'legal_name' => 'Silverdock Wholesale Training',
            'tagline' => 'Wholesale Training in Penang',
            'brand_color' => '#1d4ed8',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Malaysia',
            'city' => 'Penang',
            'currency' => 'MYR',
            'address' => '922 George Town, Penang, Malaysia',
            'timezone' => 'Asia/Kuala_Lumpur',
            'locale' => 'en_MY',
            'company_phone' => '+6000000822',
            'company_email' => 'hello@wholesale-training.test',
            'whatsapp' => '6000000822',
            'service_area' => 'Penang, Malaysia',
            'tax_name' => 'SST',
            'tax_rate' => '8',
            'invoice_prefix' => 'SILV-0822',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                WholesaleTrainingRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale Training record 1 · Hana Nguyen Silverdock · Silverdock'],
            [
                'order_no' => 'Wholesale Training record 1 · Hana Nguyen Silverdock · Silverdock',
                'account_name' => 'Hana Nguyen Silverdock',
                'location_name' => 'Hana Nguyen Silverdock',
                'quantity_count' => 14,
                'money_amount' => 1258.00,
                'renewal_on' => '2026-12-13'
            ]
        );
        WholesaleTrainingRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale Training record 2 · Kenji Tran Silverdock · Silverdock'],
            [
                'order_no' => 'Wholesale Training record 2 · Kenji Tran Silverdock · Silverdock',
                'account_name' => 'Kenji Tran Silverdock',
                'location_name' => 'Kenji Tran Silverdock',
                'quantity_count' => 19,
                'money_amount' => 1282.00,
                'renewal_on' => '2026-12-14'
            ]
        );
        WholesaleTrainingRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale Training record 3 · Mei Nguyen Silverdock · Silverdock'],
            [
                'order_no' => 'Wholesale Training record 3 · Mei Nguyen Silverdock · Silverdock',
                'account_name' => 'Mei Nguyen Silverdock',
                'location_name' => 'Mei Nguyen Silverdock',
                'quantity_count' => 24,
                'money_amount' => 1306.00,
                'renewal_on' => '2026-12-15'
            ]
        );
        WholesaleTrainingRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale Training record 4 · Sora Tran Silverdock · Silverdock'],
            [
                'order_no' => 'Wholesale Training record 4 · Sora Tran Silverdock · Silverdock',
                'account_name' => 'Sora Tran Silverdock',
                'location_name' => 'Sora Tran Silverdock',
                'quantity_count' => 29,
                'money_amount' => 1330.00,
                'renewal_on' => '2026-12-16'
            ]
        );
        WholesaleTrainingParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Training party 1 · Minh Nguyen Silverdock · Silverdock'],
            [
                'account_name' => 'Wholesale Training party 1 · Minh Nguyen Silverdock · Silverdock',
                'contact_name' => 'Minh Nguyen Silverdock',
                'location_name' => 'Minh Nguyen Silverdock',
                'handler_name' => 'Minh Nguyen Silverdock',
                'tax_amount' => 1269.00,
                'approved_flag' => true
            ]
        );
        WholesaleTrainingParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Training party 2 · Aya Tran Silverdock · Silverdock'],
            [
                'account_name' => 'Wholesale Training party 2 · Aya Tran Silverdock · Silverdock',
                'contact_name' => 'Aya Tran Silverdock',
                'location_name' => 'Aya Tran Silverdock',
                'handler_name' => 'Aya Tran Silverdock',
                'tax_amount' => 1293.00,
                'approved_flag' => false
            ]
        );
        WholesaleTrainingParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Training party 3 · Wei Nguyen Silverdock · Silverdock'],
            [
                'account_name' => 'Wholesale Training party 3 · Wei Nguyen Silverdock · Silverdock',
                'contact_name' => 'Wei Nguyen Silverdock',
                'location_name' => 'Wei Nguyen Silverdock',
                'handler_name' => 'Wei Nguyen Silverdock',
                'tax_amount' => 1317.00,
                'approved_flag' => true
            ]
        );
        WholesaleTrainingParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Training party 4 · Haruto Tran Silverdock · Silverdock'],
            [
                'account_name' => 'Wholesale Training party 4 · Haruto Tran Silverdock · Silverdock',
                'contact_name' => 'Haruto Tran Silverdock',
                'location_name' => 'Haruto Tran Silverdock',
                'handler_name' => 'Haruto Tran Silverdock',
                'tax_amount' => 1341.00,
                'approved_flag' => false
            ]
        );
        WholesaleTrainingCash::query()->updateOrCreate(
            ['reference_code' => 'Wholesale Training cash 1 · Linh Nguyen Silverdock · Silverdock'],
            [
                'reference_code' => 'Wholesale Training cash 1 · Linh Nguyen Silverdock · Silverdock',
                'receipt_sent' => true,
                'currency_code' => 'Penang Currency 1',
                'late_fee' => 1280.00,
                'issued_on' => '2026-12-13',
                'method_name' => 'cash'
            ]
        );
        WholesaleTrainingCash::query()->updateOrCreate(
            ['reference_code' => 'Wholesale Training cash 2 · Jiwoo Tran Silverdock · Silverdock'],
            [
                'reference_code' => 'Wholesale Training cash 2 · Jiwoo Tran Silverdock · Silverdock',
                'receipt_sent' => false,
                'currency_code' => 'Penang Currency 2',
                'late_fee' => 1304.00,
                'issued_on' => '2026-12-14',
                'method_name' => 'card'
            ]
        );
        WholesaleTrainingCash::query()->updateOrCreate(
            ['reference_code' => 'Wholesale Training cash 3 · An Nguyen Silverdock · Silverdock'],
            [
                'reference_code' => 'Wholesale Training cash 3 · An Nguyen Silverdock · Silverdock',
                'receipt_sent' => true,
                'currency_code' => 'Penang Currency 3',
                'late_fee' => 1328.00,
                'issued_on' => '2026-12-15',
                'method_name' => 'transfer'
            ]
        );
        WholesaleTrainingCash::query()->updateOrCreate(
            ['reference_code' => 'Wholesale Training cash 4 · Riku Tran Silverdock · Silverdock'],
            [
                'reference_code' => 'Wholesale Training cash 4 · Riku Tran Silverdock · Silverdock',
                'receipt_sent' => false,
                'currency_code' => 'Penang Currency 4',
                'late_fee' => 1352.00,
                'issued_on' => '2026-12-16',
                'method_name' => 'credit'
            ]
        );
        WholesaleTrainingCrew::query()->updateOrCreate(
            ['phone_no' => 'Wholesale Training crew 1 · Hana Nguyen Silverdock · Silverdock'],
            [
                'phone_no' => 'Wholesale Training crew 1 · Hana Nguyen Silverdock · Silverdock',
                'hired_on' => '2026-12-13',
                'active_crew' => true,
                'review_on' => '2026-12-13',
                'badge_code' => 'Penang Badge 1',
                'hourly_rate' => 1291.00
            ]
        );
        WholesaleTrainingCrew::query()->updateOrCreate(
            ['phone_no' => 'Wholesale Training crew 2 · Kenji Tran Silverdock · Silverdock'],
            [
                'phone_no' => 'Wholesale Training crew 2 · Kenji Tran Silverdock · Silverdock',
                'hired_on' => '2026-12-14',
                'active_crew' => false,
                'review_on' => '2026-12-14',
                'badge_code' => 'Penang Badge 2',
                'hourly_rate' => 1315.00
            ]
        );
        WholesaleTrainingCrew::query()->updateOrCreate(
            ['phone_no' => 'Wholesale Training crew 3 · Mei Nguyen Silverdock · Silverdock'],
            [
                'phone_no' => 'Wholesale Training crew 3 · Mei Nguyen Silverdock · Silverdock',
                'hired_on' => '2026-12-15',
                'active_crew' => true,
                'review_on' => '2026-12-15',
                'badge_code' => 'Penang Badge 3',
                'hourly_rate' => 1339.00
            ]
        );
        WholesaleTrainingCrew::query()->updateOrCreate(
            ['phone_no' => 'Wholesale Training crew 4 · Sora Tran Silverdock · Silverdock'],
            [
                'phone_no' => 'Wholesale Training crew 4 · Sora Tran Silverdock · Silverdock',
                'hired_on' => '2026-12-16',
                'active_crew' => false,
                'review_on' => '2026-12-16',
                'badge_code' => 'Penang Badge 4',
                'hourly_rate' => 1363.00
            ]
        );
        WholesaleTrainingSupply::query()->updateOrCreate(
            ['tax_number' => 'Wholesale Training supply 1 · Minh Nguyen Silverdock · Silverdock'],
            [
                'tax_number' => 'Wholesale Training supply 1 · Minh Nguyen Silverdock · Silverdock',
                'pack_qty' => 14,
                'last_cost' => 1302.00,
                'next_delivery' => '2026-12-13',
                'min_order' => 14,
                'supply_note' => 'Wholesale Training supply 1 · Minh Nguyen Silverdock · Silverdock is a wholesale row for Silverdock in Penang, Malaysia. The amount on this row is 1302.00 MYR. It belongs on the Suppliers · Wholesale Training book and is not reused by another application.'
            ]
        );
        WholesaleTrainingSupply::query()->updateOrCreate(
            ['tax_number' => 'Wholesale Training supply 2 · Aya Tran Silverdock · Silverdock'],
            [
                'tax_number' => 'Wholesale Training supply 2 · Aya Tran Silverdock · Silverdock',
                'pack_qty' => 19,
                'last_cost' => 1326.00,
                'next_delivery' => '2026-12-14',
                'min_order' => 19,
                'supply_note' => 'Wholesale Training supply 2 · Aya Tran Silverdock · Silverdock is a wholesale row for Silverdock in Penang, Malaysia. The amount on this row is 1326.00 MYR. It belongs on the Suppliers · Wholesale Training book and is not reused by another application.'
            ]
        );
        WholesaleTrainingSupply::query()->updateOrCreate(
            ['tax_number' => 'Wholesale Training supply 3 · Wei Nguyen Silverdock · Silverdock'],
            [
                'tax_number' => 'Wholesale Training supply 3 · Wei Nguyen Silverdock · Silverdock',
                'pack_qty' => 24,
                'last_cost' => 1350.00,
                'next_delivery' => '2026-12-15',
                'min_order' => 24,
                'supply_note' => 'Wholesale Training supply 3 · Wei Nguyen Silverdock · Silverdock is a wholesale row for Silverdock in Penang, Malaysia. The amount on this row is 1350.00 MYR. It belongs on the Suppliers · Wholesale Training book and is not reused by another application.'
            ]
        );
        WholesaleTrainingSupply::query()->updateOrCreate(
            ['tax_number' => 'Wholesale Training supply 4 · Haruto Tran Silverdock · Silverdock'],
            [
                'tax_number' => 'Wholesale Training supply 4 · Haruto Tran Silverdock · Silverdock',
                'pack_qty' => 29,
                'last_cost' => 1374.00,
                'next_delivery' => '2026-12-16',
                'min_order' => 29,
                'supply_note' => 'Wholesale Training supply 4 · Haruto Tran Silverdock · Silverdock is a wholesale row for Silverdock in Penang, Malaysia. The amount on this row is 1374.00 MYR. It belongs on the Suppliers · Wholesale Training book and is not reused by another application.'
            ]
        );
        WholesaleTrainingDiary::query()->updateOrCreate(
            ['owner_name' => 'Wholesale Training diary 1 · Linh Nguyen Silverdock · Silverdock'],
            [
                'owner_name' => 'Wholesale Training diary 1 · Linh Nguyen Silverdock · Silverdock',
                'location_name' => 'Linh Nguyen Silverdock',
                'witness_name' => 'Linh Nguyen Silverdock',
                'cost_impact' => 1313.00,
                'public_flag' => true,
                'diary_note' => 'Wholesale Training diary 1 · Linh Nguyen Silverdock · Silverdock is a wholesale row for Silverdock in Penang, Malaysia. The amount on this row is 1313.00 MYR. It belongs on the Diary · Silverdock book and is not reused by another application.'
            ]
        );
        WholesaleTrainingDiary::query()->updateOrCreate(
            ['owner_name' => 'Wholesale Training diary 2 · Jiwoo Tran Silverdock · Silverdock'],
            [
                'owner_name' => 'Wholesale Training diary 2 · Jiwoo Tran Silverdock · Silverdock',
                'location_name' => 'Jiwoo Tran Silverdock',
                'witness_name' => 'Jiwoo Tran Silverdock',
                'cost_impact' => 1337.00,
                'public_flag' => false,
                'diary_note' => 'Wholesale Training diary 2 · Jiwoo Tran Silverdock · Silverdock is a wholesale row for Silverdock in Penang, Malaysia. The amount on this row is 1337.00 MYR. It belongs on the Diary · Silverdock book and is not reused by another application.'
            ]
        );
        WholesaleTrainingDiary::query()->updateOrCreate(
            ['owner_name' => 'Wholesale Training diary 3 · An Nguyen Silverdock · Silverdock'],
            [
                'owner_name' => 'Wholesale Training diary 3 · An Nguyen Silverdock · Silverdock',
                'location_name' => 'An Nguyen Silverdock',
                'witness_name' => 'An Nguyen Silverdock',
                'cost_impact' => 1361.00,
                'public_flag' => true,
                'diary_note' => 'Wholesale Training diary 3 · An Nguyen Silverdock · Silverdock is a wholesale row for Silverdock in Penang, Malaysia. The amount on this row is 1361.00 MYR. It belongs on the Diary · Silverdock book and is not reused by another application.'
            ]
        );
        WholesaleTrainingDiary::query()->updateOrCreate(
            ['owner_name' => 'Wholesale Training diary 4 · Riku Tran Silverdock · Silverdock'],
            [
                'owner_name' => 'Wholesale Training diary 4 · Riku Tran Silverdock · Silverdock',
                'location_name' => 'Riku Tran Silverdock',
                'witness_name' => 'Riku Tran Silverdock',
                'cost_impact' => 1385.00,
                'public_flag' => false,
                'diary_note' => 'Wholesale Training diary 4 · Riku Tran Silverdock · Silverdock is a wholesale row for Silverdock in Penang, Malaysia. The amount on this row is 1385.00 MYR. It belongs on the Diary · Silverdock book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'wholesale-training-open'],
            [
                'title' => 'How Silverdock opens Wholesale Training',
                'excerpt' => 'Penang is where Silverdock put Wholesale Training. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Silverdock in Penang runs Wholesale Training from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'wholesale-training-monday'],
            [
                'title' => 'Wholesale Training Monday checklist',
                'category' => 'wholesale',
                'body' => 'Open Wholesale Training, then Money · Silverdock, then Diary · Silverdock. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
