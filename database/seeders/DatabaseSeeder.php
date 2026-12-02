<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\FranchiseFoodManagerRecord;
use App\Models\FranchiseFoodManagerParty;
use App\Models\FranchiseFoodManagerCash;
use App\Models\FranchiseFoodManagerCrew;
use App\Models\FranchiseFoodManagerSupply;
use App\Models\FranchiseFoodManagerDiary;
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
                'name' => 'Kindreddesk Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+25100000126',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@franchise-food-manager.test'],
            [
                'name' => 'Amara Mwangi Kindreddesk',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+251000001261',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@franchise-food-manager.test'],
            [
                'name' => 'Chika Okeke Kindreddesk',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+251000001262',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Kindreddesk',
            'legal_name' => 'Kindreddesk Franchise Food Manager',
            'tagline' => 'Franchise Food Manager in Addis Ababa',
            'brand_color' => '#1d4ed8',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Ethiopia',
            'city' => 'Addis Ababa',
            'currency' => 'ETB',
            'address' => '226 Bole Road, Addis Ababa, Ethiopia',
            'timezone' => 'Africa/Addis_Ababa',
            'locale' => 'en_ET',
            'company_phone' => '+25100000126',
            'company_email' => 'hello@franchise-food-manager.test',
            'whatsapp' => '25100000126',
            'service_area' => 'Addis Ababa, Ethiopia',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'KIND-0126',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                FranchiseFoodManagerRecord::query()->updateOrCreate(
            ['ticket_no' => 'Franchise Food Manager record 1 · Amara Mwangi Kindreddesk · Kindreddesk'],
            [
                'ticket_no' => 'Franchise Food Manager record 1 · Amara Mwangi Kindreddesk · Kindreddesk',
                'table_code' => 'Addis Ababa Table 1',
                'cover_count' => 38,
                'money_amount' => 2434.00,
                'external_ref' => 'Addis Ababa External reference 1',
                'condition_note' => 'Franchise Food Manager record 1 · Amara Mwangi Kindreddesk · Kindreddesk is a restaurant row for Kindreddesk in Addis Ababa, Ethiopia. The amount on this row is 2434.00 ETB. It belongs on the Franchise Food Manager book and is not reused by another application.'
            ]
        );
        FranchiseFoodManagerRecord::query()->updateOrCreate(
            ['ticket_no' => 'Franchise Food Manager record 2 · Chika Okeke Kindreddesk · Kindreddesk'],
            [
                'ticket_no' => 'Franchise Food Manager record 2 · Chika Okeke Kindreddesk · Kindreddesk',
                'table_code' => 'Addis Ababa Table 2',
                'cover_count' => 43,
                'money_amount' => 2458.00,
                'external_ref' => 'Addis Ababa External reference 2',
                'condition_note' => 'Franchise Food Manager record 2 · Chika Okeke Kindreddesk · Kindreddesk is a restaurant row for Kindreddesk in Addis Ababa, Ethiopia. The amount on this row is 2458.00 ETB. It belongs on the Franchise Food Manager book and is not reused by another application.'
            ]
        );
        FranchiseFoodManagerRecord::query()->updateOrCreate(
            ['ticket_no' => 'Franchise Food Manager record 3 · Kwame Mwangi Kindreddesk · Kindreddesk'],
            [
                'ticket_no' => 'Franchise Food Manager record 3 · Kwame Mwangi Kindreddesk · Kindreddesk',
                'table_code' => 'Addis Ababa Table 3',
                'cover_count' => 48,
                'money_amount' => 2482.00,
                'external_ref' => 'Addis Ababa External reference 3',
                'condition_note' => 'Franchise Food Manager record 3 · Kwame Mwangi Kindreddesk · Kindreddesk is a restaurant row for Kindreddesk in Addis Ababa, Ethiopia. The amount on this row is 2482.00 ETB. It belongs on the Franchise Food Manager book and is not reused by another application.'
            ]
        );
        FranchiseFoodManagerRecord::query()->updateOrCreate(
            ['ticket_no' => 'Franchise Food Manager record 4 · Amina Okeke Kindreddesk · Kindreddesk'],
            [
                'ticket_no' => 'Franchise Food Manager record 4 · Amina Okeke Kindreddesk · Kindreddesk',
                'table_code' => 'Addis Ababa Table 4',
                'cover_count' => 53,
                'money_amount' => 2506.00,
                'external_ref' => 'Addis Ababa External reference 4',
                'condition_note' => 'Franchise Food Manager record 4 · Amina Okeke Kindreddesk · Kindreddesk is a restaurant row for Kindreddesk in Addis Ababa, Ethiopia. The amount on this row is 2506.00 ETB. It belongs on the Franchise Food Manager book and is not reused by another application.'
            ]
        );
        FranchiseFoodManagerParty::query()->updateOrCreate(
            ['guest_name' => 'Franchise Food Manager party 1 · Jelani Mwangi Kindreddesk · Kindreddesk'],
            [
                'guest_name' => 'Franchise Food Manager party 1 · Jelani Mwangi Kindreddesk · Kindreddesk',
                'favourite_dish' => 'Addis Ababa Favourite dish 1',
                'cover_count' => 38,
                'account_name' => 'Jelani Mwangi Kindreddesk',
                'open_balance' => 2445.00,
                'credit_ok' => true
            ]
        );
        FranchiseFoodManagerParty::query()->updateOrCreate(
            ['guest_name' => 'Franchise Food Manager party 2 · Zuri Okeke Kindreddesk · Kindreddesk'],
            [
                'guest_name' => 'Franchise Food Manager party 2 · Zuri Okeke Kindreddesk · Kindreddesk',
                'favourite_dish' => 'Addis Ababa Favourite dish 2',
                'cover_count' => 43,
                'account_name' => 'Zuri Okeke Kindreddesk',
                'open_balance' => 2469.00,
                'credit_ok' => false
            ]
        );
        FranchiseFoodManagerParty::query()->updateOrCreate(
            ['guest_name' => 'Franchise Food Manager party 3 · Kofi Mwangi Kindreddesk · Kindreddesk'],
            [
                'guest_name' => 'Franchise Food Manager party 3 · Kofi Mwangi Kindreddesk · Kindreddesk',
                'favourite_dish' => 'Addis Ababa Favourite dish 3',
                'cover_count' => 48,
                'account_name' => 'Kofi Mwangi Kindreddesk',
                'open_balance' => 2493.00,
                'credit_ok' => true
            ]
        );
        FranchiseFoodManagerParty::query()->updateOrCreate(
            ['guest_name' => 'Franchise Food Manager party 4 · Ayo Okeke Kindreddesk · Kindreddesk'],
            [
                'guest_name' => 'Franchise Food Manager party 4 · Ayo Okeke Kindreddesk · Kindreddesk',
                'favourite_dish' => 'Addis Ababa Favourite dish 4',
                'cover_count' => 53,
                'account_name' => 'Ayo Okeke Kindreddesk',
                'open_balance' => 2517.00,
                'credit_ok' => false
            ]
        );
        FranchiseFoodManagerCash::query()->updateOrCreate(
            ['money_title' => 'Franchise Food Manager cash 1 · Imani Mwangi Kindreddesk · Kindreddesk'],
            [
                'money_title' => 'Franchise Food Manager cash 1 · Imani Mwangi Kindreddesk · Kindreddesk',
                'net_amount' => 2456.00,
                'paid_amount' => 2456.00,
                'reference_code' => 'Addis Ababa Reference 1',
                'receipt_sent' => true,
                'approved_flag' => true
            ]
        );
        FranchiseFoodManagerCash::query()->updateOrCreate(
            ['money_title' => 'Franchise Food Manager cash 2 · Thabo Okeke Kindreddesk · Kindreddesk'],
            [
                'money_title' => 'Franchise Food Manager cash 2 · Thabo Okeke Kindreddesk · Kindreddesk',
                'net_amount' => 2480.00,
                'paid_amount' => 2480.00,
                'reference_code' => 'Addis Ababa Reference 2',
                'receipt_sent' => false,
                'approved_flag' => false
            ]
        );
        FranchiseFoodManagerCash::query()->updateOrCreate(
            ['money_title' => 'Franchise Food Manager cash 3 · Nia Mwangi Kindreddesk · Kindreddesk'],
            [
                'money_title' => 'Franchise Food Manager cash 3 · Nia Mwangi Kindreddesk · Kindreddesk',
                'net_amount' => 2504.00,
                'paid_amount' => 2504.00,
                'reference_code' => 'Addis Ababa Reference 3',
                'receipt_sent' => true,
                'approved_flag' => true
            ]
        );
        FranchiseFoodManagerCash::query()->updateOrCreate(
            ['money_title' => 'Franchise Food Manager cash 4 · Sefu Okeke Kindreddesk · Kindreddesk'],
            [
                'money_title' => 'Franchise Food Manager cash 4 · Sefu Okeke Kindreddesk · Kindreddesk',
                'net_amount' => 2528.00,
                'paid_amount' => 2528.00,
                'reference_code' => 'Addis Ababa Reference 4',
                'receipt_sent' => false,
                'approved_flag' => false
            ]
        );
        FranchiseFoodManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Franchise Food Manager crew 1 · Amara Mwangi Kindreddesk · Kindreddesk'],
            [
                'crew_name' => 'Franchise Food Manager crew 1 · Amara Mwangi Kindreddesk · Kindreddesk',
                'phone_no' => 'Addis Ababa Phone 1',
                'skill_name' => 'Amara Mwangi Kindreddesk',
                'overtime_ok' => true,
                'badge_code' => 'Addis Ababa Badge 1',
                'language_name' => 'Amara Mwangi Kindreddesk'
            ]
        );
        FranchiseFoodManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Franchise Food Manager crew 2 · Chika Okeke Kindreddesk · Kindreddesk'],
            [
                'crew_name' => 'Franchise Food Manager crew 2 · Chika Okeke Kindreddesk · Kindreddesk',
                'phone_no' => 'Addis Ababa Phone 2',
                'skill_name' => 'Chika Okeke Kindreddesk',
                'overtime_ok' => false,
                'badge_code' => 'Addis Ababa Badge 2',
                'language_name' => 'Chika Okeke Kindreddesk'
            ]
        );
        FranchiseFoodManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Franchise Food Manager crew 3 · Kwame Mwangi Kindreddesk · Kindreddesk'],
            [
                'crew_name' => 'Franchise Food Manager crew 3 · Kwame Mwangi Kindreddesk · Kindreddesk',
                'phone_no' => 'Addis Ababa Phone 3',
                'skill_name' => 'Kwame Mwangi Kindreddesk',
                'overtime_ok' => true,
                'badge_code' => 'Addis Ababa Badge 3',
                'language_name' => 'Kwame Mwangi Kindreddesk'
            ]
        );
        FranchiseFoodManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Franchise Food Manager crew 4 · Amina Okeke Kindreddesk · Kindreddesk'],
            [
                'crew_name' => 'Franchise Food Manager crew 4 · Amina Okeke Kindreddesk · Kindreddesk',
                'phone_no' => 'Addis Ababa Phone 4',
                'skill_name' => 'Amina Okeke Kindreddesk',
                'overtime_ok' => false,
                'badge_code' => 'Addis Ababa Badge 4',
                'language_name' => 'Amina Okeke Kindreddesk'
            ]
        );
        FranchiseFoodManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Franchise Food Manager supply 1 · Jelani Mwangi Kindreddesk · Kindreddesk'],
            [
                'supplier_name' => 'Franchise Food Manager supply 1 · Jelani Mwangi Kindreddesk · Kindreddesk',
                'lead_days' => 38,
                'preferred' => true,
                'min_order' => 38,
                'contract_until' => '2026-12-19',
                'tax_number' => 'Addis Ababa Tax number 1'
            ]
        );
        FranchiseFoodManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Franchise Food Manager supply 2 · Zuri Okeke Kindreddesk · Kindreddesk'],
            [
                'supplier_name' => 'Franchise Food Manager supply 2 · Zuri Okeke Kindreddesk · Kindreddesk',
                'lead_days' => 43,
                'preferred' => false,
                'min_order' => 43,
                'contract_until' => '2026-12-20',
                'tax_number' => 'Addis Ababa Tax number 2'
            ]
        );
        FranchiseFoodManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Franchise Food Manager supply 3 · Kofi Mwangi Kindreddesk · Kindreddesk'],
            [
                'supplier_name' => 'Franchise Food Manager supply 3 · Kofi Mwangi Kindreddesk · Kindreddesk',
                'lead_days' => 48,
                'preferred' => true,
                'min_order' => 48,
                'contract_until' => '2026-12-21',
                'tax_number' => 'Addis Ababa Tax number 3'
            ]
        );
        FranchiseFoodManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Franchise Food Manager supply 4 · Ayo Okeke Kindreddesk · Kindreddesk'],
            [
                'supplier_name' => 'Franchise Food Manager supply 4 · Ayo Okeke Kindreddesk · Kindreddesk',
                'lead_days' => 53,
                'preferred' => false,
                'min_order' => 53,
                'contract_until' => '2026-12-22',
                'tax_number' => 'Addis Ababa Tax number 4'
            ]
        );
        FranchiseFoodManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Franchise Food Manager diary 1 · Imani Mwangi Kindreddesk · Kindreddesk'],
            [
                'entry_title' => 'Franchise Food Manager diary 1 · Imani Mwangi Kindreddesk · Kindreddesk',
                'closed_flag' => true,
                'entry_body' => 'Franchise Food Manager diary 1 · Imani Mwangi Kindreddesk · Kindreddesk is a restaurant row for Kindreddesk in Addis Ababa, Ethiopia. The amount on this row is 2489.00 ETB. It belongs on the Diary · Kindreddesk book and is not reused by another application.',
                'witness_name' => 'Imani Mwangi Kindreddesk',
                'minutes_spent' => 38,
                'diary_note' => 'Franchise Food Manager diary 1 · Imani Mwangi Kindreddesk · Kindreddesk is a restaurant row for Kindreddesk in Addis Ababa, Ethiopia. The amount on this row is 2489.00 ETB. It belongs on the Diary · Kindreddesk book and is not reused by another application.'
            ]
        );
        FranchiseFoodManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Franchise Food Manager diary 2 · Thabo Okeke Kindreddesk · Kindreddesk'],
            [
                'entry_title' => 'Franchise Food Manager diary 2 · Thabo Okeke Kindreddesk · Kindreddesk',
                'closed_flag' => false,
                'entry_body' => 'Franchise Food Manager diary 2 · Thabo Okeke Kindreddesk · Kindreddesk is a restaurant row for Kindreddesk in Addis Ababa, Ethiopia. The amount on this row is 2513.00 ETB. It belongs on the Diary · Kindreddesk book and is not reused by another application.',
                'witness_name' => 'Thabo Okeke Kindreddesk',
                'minutes_spent' => 43,
                'diary_note' => 'Franchise Food Manager diary 2 · Thabo Okeke Kindreddesk · Kindreddesk is a restaurant row for Kindreddesk in Addis Ababa, Ethiopia. The amount on this row is 2513.00 ETB. It belongs on the Diary · Kindreddesk book and is not reused by another application.'
            ]
        );
        FranchiseFoodManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Franchise Food Manager diary 3 · Nia Mwangi Kindreddesk · Kindreddesk'],
            [
                'entry_title' => 'Franchise Food Manager diary 3 · Nia Mwangi Kindreddesk · Kindreddesk',
                'closed_flag' => true,
                'entry_body' => 'Franchise Food Manager diary 3 · Nia Mwangi Kindreddesk · Kindreddesk is a restaurant row for Kindreddesk in Addis Ababa, Ethiopia. The amount on this row is 2537.00 ETB. It belongs on the Diary · Kindreddesk book and is not reused by another application.',
                'witness_name' => 'Nia Mwangi Kindreddesk',
                'minutes_spent' => 48,
                'diary_note' => 'Franchise Food Manager diary 3 · Nia Mwangi Kindreddesk · Kindreddesk is a restaurant row for Kindreddesk in Addis Ababa, Ethiopia. The amount on this row is 2537.00 ETB. It belongs on the Diary · Kindreddesk book and is not reused by another application.'
            ]
        );
        FranchiseFoodManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Franchise Food Manager diary 4 · Sefu Okeke Kindreddesk · Kindreddesk'],
            [
                'entry_title' => 'Franchise Food Manager diary 4 · Sefu Okeke Kindreddesk · Kindreddesk',
                'closed_flag' => false,
                'entry_body' => 'Franchise Food Manager diary 4 · Sefu Okeke Kindreddesk · Kindreddesk is a restaurant row for Kindreddesk in Addis Ababa, Ethiopia. The amount on this row is 2561.00 ETB. It belongs on the Diary · Kindreddesk book and is not reused by another application.',
                'witness_name' => 'Sefu Okeke Kindreddesk',
                'minutes_spent' => 53,
                'diary_note' => 'Franchise Food Manager diary 4 · Sefu Okeke Kindreddesk · Kindreddesk is a restaurant row for Kindreddesk in Addis Ababa, Ethiopia. The amount on this row is 2561.00 ETB. It belongs on the Diary · Kindreddesk book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'franchise-food-manager-open'],
            [
                'title' => 'How Kindreddesk opens Franchise Food Manager',
                'excerpt' => 'Addis Ababa is where Kindreddesk put Franchise Food Manager. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Kindreddesk in Addis Ababa runs Franchise Food Manager from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'franchise-food-manager-monday'],
            [
                'title' => 'Franchise Food Manager Monday checklist',
                'category' => 'restaurant',
                'body' => 'Open Franchise Food Manager, then Money · Kindreddesk, then Diary · Kindreddesk. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
