<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RetailChainExtraRecord;
use App\Models\RetailChainExtraParty;
use App\Models\RetailChainExtraCash;
use App\Models\RetailChainExtraCrew;
use App\Models\RetailChainExtraSupply;
use App\Models\RetailChainExtraDiary;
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
                'name' => 'Harborpoint Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+2000000902',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@retail-chain-extra.test'],
            [
                'name' => 'Omar Farouk Harborpoint',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+20000009021',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@retail-chain-extra.test'],
            [
                'name' => 'Layla Rahal Harborpoint',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+20000009022',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Harborpoint',
            'legal_name' => 'Harborpoint Retail Chain Extra',
            'tagline' => 'Retail Chain Extra in Cairo',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Egypt',
            'city' => 'Cairo',
            'currency' => 'EGP',
            'address' => '1002 Talaat Harb, Cairo, Egypt',
            'timezone' => 'Africa/Cairo',
            'locale' => 'ar_EG',
            'company_phone' => '+2000000902',
            'company_email' => 'hello@retail-chain-extra.test',
            'whatsapp' => '2000000902',
            'service_area' => 'Cairo, Egypt',
            'tax_name' => 'VAT',
            'tax_rate' => '14',
            'invoice_prefix' => 'HARB-0902',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                RetailChainExtraRecord::query()->updateOrCreate(
            ['job_title' => 'Retail Chain Extra record 1 · Omar Farouk Harborpoint · Harborpoint'],
            [
                'job_title' => 'Retail Chain Extra record 1 · Omar Farouk Harborpoint · Harborpoint',
                'booked_for' => '2026-12-12 08:15:00',
                'charge_amt' => 2778.00,
                'opened_on' => '2026-12-12',
                'location_name' => 'Omar Farouk Harborpoint',
                'approved_flag' => true
            ]
        );
        RetailChainExtraRecord::query()->updateOrCreate(
            ['job_title' => 'Retail Chain Extra record 2 · Layla Rahal Harborpoint · Harborpoint'],
            [
                'job_title' => 'Retail Chain Extra record 2 · Layla Rahal Harborpoint · Harborpoint',
                'booked_for' => '2026-12-13 09:15:00',
                'charge_amt' => 2802.00,
                'opened_on' => '2026-12-13',
                'location_name' => 'Layla Rahal Harborpoint',
                'approved_flag' => false
            ]
        );
        RetailChainExtraRecord::query()->updateOrCreate(
            ['job_title' => 'Retail Chain Extra record 3 · Hassan Farouk Harborpoint · Harborpoint'],
            [
                'job_title' => 'Retail Chain Extra record 3 · Hassan Farouk Harborpoint · Harborpoint',
                'booked_for' => '2026-12-14 10:15:00',
                'charge_amt' => 2826.00,
                'opened_on' => '2026-12-14',
                'location_name' => 'Hassan Farouk Harborpoint',
                'approved_flag' => true
            ]
        );
        RetailChainExtraRecord::query()->updateOrCreate(
            ['job_title' => 'Retail Chain Extra record 4 · Yara Rahal Harborpoint · Harborpoint'],
            [
                'job_title' => 'Retail Chain Extra record 4 · Yara Rahal Harborpoint · Harborpoint',
                'booked_for' => '2026-12-15 11:15:00',
                'charge_amt' => 2850.00,
                'opened_on' => '2026-12-15',
                'location_name' => 'Yara Rahal Harborpoint',
                'approved_flag' => false
            ]
        );
        RetailChainExtraParty::query()->updateOrCreate(
            ['account_name' => 'Retail Chain Extra party 1 · Karim Farouk Harborpoint · Harborpoint'],
            [
                'account_name' => 'Retail Chain Extra party 1 · Karim Farouk Harborpoint · Harborpoint',
                'phone_no' => 'Cairo Phone 1',
                'city_name' => 'Karim Farouk Harborpoint',
                'credit_ok' => true,
                'account_note' => 'Retail Chain Extra party 1 · Karim Farouk Harborpoint · Harborpoint is a local business row for Harborpoint in Cairo, Egypt. The amount on this row is 2789.00 EGP. It belongs on the Accounts · Retail Chain Extra book and is not reused by another application.',
                'approved_flag' => true
            ]
        );
        RetailChainExtraParty::query()->updateOrCreate(
            ['account_name' => 'Retail Chain Extra party 2 · Hiba Rahal Harborpoint · Harborpoint'],
            [
                'account_name' => 'Retail Chain Extra party 2 · Hiba Rahal Harborpoint · Harborpoint',
                'phone_no' => 'Cairo Phone 2',
                'city_name' => 'Hiba Rahal Harborpoint',
                'credit_ok' => false,
                'account_note' => 'Retail Chain Extra party 2 · Hiba Rahal Harborpoint · Harborpoint is a local business row for Harborpoint in Cairo, Egypt. The amount on this row is 2813.00 EGP. It belongs on the Accounts · Retail Chain Extra book and is not reused by another application.',
                'approved_flag' => false
            ]
        );
        RetailChainExtraParty::query()->updateOrCreate(
            ['account_name' => 'Retail Chain Extra party 3 · Samir Farouk Harborpoint · Harborpoint'],
            [
                'account_name' => 'Retail Chain Extra party 3 · Samir Farouk Harborpoint · Harborpoint',
                'phone_no' => 'Cairo Phone 3',
                'city_name' => 'Samir Farouk Harborpoint',
                'credit_ok' => true,
                'account_note' => 'Retail Chain Extra party 3 · Samir Farouk Harborpoint · Harborpoint is a local business row for Harborpoint in Cairo, Egypt. The amount on this row is 2837.00 EGP. It belongs on the Accounts · Retail Chain Extra book and is not reused by another application.',
                'approved_flag' => true
            ]
        );
        RetailChainExtraParty::query()->updateOrCreate(
            ['account_name' => 'Retail Chain Extra party 4 · Dina Rahal Harborpoint · Harborpoint'],
            [
                'account_name' => 'Retail Chain Extra party 4 · Dina Rahal Harborpoint · Harborpoint',
                'phone_no' => 'Cairo Phone 4',
                'city_name' => 'Dina Rahal Harborpoint',
                'credit_ok' => false,
                'account_note' => 'Retail Chain Extra party 4 · Dina Rahal Harborpoint · Harborpoint is a local business row for Harborpoint in Cairo, Egypt. The amount on this row is 2861.00 EGP. It belongs on the Accounts · Retail Chain Extra book and is not reused by another application.',
                'approved_flag' => false
            ]
        );
        RetailChainExtraCash::query()->updateOrCreate(
            ['reference_code' => 'Retail Chain Extra cash 1 · Rashid Farouk Harborpoint · Harborpoint'],
            [
                'reference_code' => 'Retail Chain Extra cash 1 · Rashid Farouk Harborpoint · Harborpoint',
                'chase_on' => '2026-12-12',
                'money_note' => 'Retail Chain Extra cash 1 · Rashid Farouk Harborpoint · Harborpoint is a local business row for Harborpoint in Cairo, Egypt. The amount on this row is 2800.00 EGP. It belongs on the Money · Harborpoint book and is not reused by another application.',
                'tax_amount' => 2800.00,
                'paid_amount' => 2800.00,
                'method_name' => 'cash'
            ]
        );
        RetailChainExtraCash::query()->updateOrCreate(
            ['reference_code' => 'Retail Chain Extra cash 2 · Salma Rahal Harborpoint · Harborpoint'],
            [
                'reference_code' => 'Retail Chain Extra cash 2 · Salma Rahal Harborpoint · Harborpoint',
                'chase_on' => '2026-12-13',
                'money_note' => 'Retail Chain Extra cash 2 · Salma Rahal Harborpoint · Harborpoint is a local business row for Harborpoint in Cairo, Egypt. The amount on this row is 2824.00 EGP. It belongs on the Money · Harborpoint book and is not reused by another application.',
                'tax_amount' => 2824.00,
                'paid_amount' => 2824.00,
                'method_name' => 'card'
            ]
        );
        RetailChainExtraCash::query()->updateOrCreate(
            ['reference_code' => 'Retail Chain Extra cash 3 · Farid Farouk Harborpoint · Harborpoint'],
            [
                'reference_code' => 'Retail Chain Extra cash 3 · Farid Farouk Harborpoint · Harborpoint',
                'chase_on' => '2026-12-14',
                'money_note' => 'Retail Chain Extra cash 3 · Farid Farouk Harborpoint · Harborpoint is a local business row for Harborpoint in Cairo, Egypt. The amount on this row is 2848.00 EGP. It belongs on the Money · Harborpoint book and is not reused by another application.',
                'tax_amount' => 2848.00,
                'paid_amount' => 2848.00,
                'method_name' => 'transfer'
            ]
        );
        RetailChainExtraCash::query()->updateOrCreate(
            ['reference_code' => 'Retail Chain Extra cash 4 · Amira Rahal Harborpoint · Harborpoint'],
            [
                'reference_code' => 'Retail Chain Extra cash 4 · Amira Rahal Harborpoint · Harborpoint',
                'chase_on' => '2026-12-15',
                'money_note' => 'Retail Chain Extra cash 4 · Amira Rahal Harborpoint · Harborpoint is a local business row for Harborpoint in Cairo, Egypt. The amount on this row is 2872.00 EGP. It belongs on the Money · Harborpoint book and is not reused by another application.',
                'tax_amount' => 2872.00,
                'paid_amount' => 2872.00,
                'method_name' => 'credit'
            ]
        );
        RetailChainExtraCrew::query()->updateOrCreate(
            ['station_name' => 'Retail Chain Extra crew 1 · Omar Farouk Harborpoint · Harborpoint'],
            [
                'station_name' => 'Retail Chain Extra crew 1 · Omar Farouk Harborpoint · Harborpoint',
                'overtime_ok' => true,
                'emergency_name' => 'Omar Farouk Harborpoint',
                'language_name' => 'Omar Farouk Harborpoint',
                'hired_on' => '2026-12-12',
                'active_crew' => true
            ]
        );
        RetailChainExtraCrew::query()->updateOrCreate(
            ['station_name' => 'Retail Chain Extra crew 2 · Layla Rahal Harborpoint · Harborpoint'],
            [
                'station_name' => 'Retail Chain Extra crew 2 · Layla Rahal Harborpoint · Harborpoint',
                'overtime_ok' => false,
                'emergency_name' => 'Layla Rahal Harborpoint',
                'language_name' => 'Layla Rahal Harborpoint',
                'hired_on' => '2026-12-13',
                'active_crew' => false
            ]
        );
        RetailChainExtraCrew::query()->updateOrCreate(
            ['station_name' => 'Retail Chain Extra crew 3 · Hassan Farouk Harborpoint · Harborpoint'],
            [
                'station_name' => 'Retail Chain Extra crew 3 · Hassan Farouk Harborpoint · Harborpoint',
                'overtime_ok' => true,
                'emergency_name' => 'Hassan Farouk Harborpoint',
                'language_name' => 'Hassan Farouk Harborpoint',
                'hired_on' => '2026-12-14',
                'active_crew' => true
            ]
        );
        RetailChainExtraCrew::query()->updateOrCreate(
            ['station_name' => 'Retail Chain Extra crew 4 · Yara Rahal Harborpoint · Harborpoint'],
            [
                'station_name' => 'Retail Chain Extra crew 4 · Yara Rahal Harborpoint · Harborpoint',
                'overtime_ok' => false,
                'emergency_name' => 'Yara Rahal Harborpoint',
                'language_name' => 'Yara Rahal Harborpoint',
                'hired_on' => '2026-12-15',
                'active_crew' => false
            ]
        );
        RetailChainExtraSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Retail Chain Extra supply 1 · Karim Farouk Harborpoint · Harborpoint'],
            [
                'warehouse_name' => 'Retail Chain Extra supply 1 · Karim Farouk Harborpoint · Harborpoint',
                'next_delivery' => '2026-12-12',
                'preferred' => true,
                'min_order' => 4,
                'contract_until' => '2026-12-12',
                'quality_ok' => true
            ]
        );
        RetailChainExtraSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Retail Chain Extra supply 2 · Hiba Rahal Harborpoint · Harborpoint'],
            [
                'warehouse_name' => 'Retail Chain Extra supply 2 · Hiba Rahal Harborpoint · Harborpoint',
                'next_delivery' => '2026-12-13',
                'preferred' => false,
                'min_order' => 9,
                'contract_until' => '2026-12-13',
                'quality_ok' => false
            ]
        );
        RetailChainExtraSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Retail Chain Extra supply 3 · Samir Farouk Harborpoint · Harborpoint'],
            [
                'warehouse_name' => 'Retail Chain Extra supply 3 · Samir Farouk Harborpoint · Harborpoint',
                'next_delivery' => '2026-12-14',
                'preferred' => true,
                'min_order' => 14,
                'contract_until' => '2026-12-14',
                'quality_ok' => true
            ]
        );
        RetailChainExtraSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Retail Chain Extra supply 4 · Dina Rahal Harborpoint · Harborpoint'],
            [
                'warehouse_name' => 'Retail Chain Extra supply 4 · Dina Rahal Harborpoint · Harborpoint',
                'next_delivery' => '2026-12-15',
                'preferred' => false,
                'min_order' => 19,
                'contract_until' => '2026-12-15',
                'quality_ok' => false
            ]
        );
        RetailChainExtraDiary::query()->updateOrCreate(
            ['witness_name' => 'Retail Chain Extra diary 1 · Rashid Farouk Harborpoint · Harborpoint'],
            [
                'witness_name' => 'Retail Chain Extra diary 1 · Rashid Farouk Harborpoint · Harborpoint',
                'attachment_ref' => 'Cairo File reference 1',
                'minutes_spent' => 4,
                'next_step' => 'Cairo Next step 1',
                'diary_note' => 'Retail Chain Extra diary 1 · Rashid Farouk Harborpoint · Harborpoint is a local business row for Harborpoint in Cairo, Egypt. The amount on this row is 2833.00 EGP. It belongs on the Diary · Harborpoint book and is not reused by another application.',
                'entry_body' => 'Retail Chain Extra diary 1 · Rashid Farouk Harborpoint · Harborpoint is a local business row for Harborpoint in Cairo, Egypt. The amount on this row is 2833.00 EGP. It belongs on the Diary · Harborpoint book and is not reused by another application.'
            ]
        );
        RetailChainExtraDiary::query()->updateOrCreate(
            ['witness_name' => 'Retail Chain Extra diary 2 · Salma Rahal Harborpoint · Harborpoint'],
            [
                'witness_name' => 'Retail Chain Extra diary 2 · Salma Rahal Harborpoint · Harborpoint',
                'attachment_ref' => 'Cairo File reference 2',
                'minutes_spent' => 9,
                'next_step' => 'Cairo Next step 2',
                'diary_note' => 'Retail Chain Extra diary 2 · Salma Rahal Harborpoint · Harborpoint is a local business row for Harborpoint in Cairo, Egypt. The amount on this row is 2857.00 EGP. It belongs on the Diary · Harborpoint book and is not reused by another application.',
                'entry_body' => 'Retail Chain Extra diary 2 · Salma Rahal Harborpoint · Harborpoint is a local business row for Harborpoint in Cairo, Egypt. The amount on this row is 2857.00 EGP. It belongs on the Diary · Harborpoint book and is not reused by another application.'
            ]
        );
        RetailChainExtraDiary::query()->updateOrCreate(
            ['witness_name' => 'Retail Chain Extra diary 3 · Farid Farouk Harborpoint · Harborpoint'],
            [
                'witness_name' => 'Retail Chain Extra diary 3 · Farid Farouk Harborpoint · Harborpoint',
                'attachment_ref' => 'Cairo File reference 3',
                'minutes_spent' => 14,
                'next_step' => 'Cairo Next step 3',
                'diary_note' => 'Retail Chain Extra diary 3 · Farid Farouk Harborpoint · Harborpoint is a local business row for Harborpoint in Cairo, Egypt. The amount on this row is 2881.00 EGP. It belongs on the Diary · Harborpoint book and is not reused by another application.',
                'entry_body' => 'Retail Chain Extra diary 3 · Farid Farouk Harborpoint · Harborpoint is a local business row for Harborpoint in Cairo, Egypt. The amount on this row is 2881.00 EGP. It belongs on the Diary · Harborpoint book and is not reused by another application.'
            ]
        );
        RetailChainExtraDiary::query()->updateOrCreate(
            ['witness_name' => 'Retail Chain Extra diary 4 · Amira Rahal Harborpoint · Harborpoint'],
            [
                'witness_name' => 'Retail Chain Extra diary 4 · Amira Rahal Harborpoint · Harborpoint',
                'attachment_ref' => 'Cairo File reference 4',
                'minutes_spent' => 19,
                'next_step' => 'Cairo Next step 4',
                'diary_note' => 'Retail Chain Extra diary 4 · Amira Rahal Harborpoint · Harborpoint is a local business row for Harborpoint in Cairo, Egypt. The amount on this row is 2905.00 EGP. It belongs on the Diary · Harborpoint book and is not reused by another application.',
                'entry_body' => 'Retail Chain Extra diary 4 · Amira Rahal Harborpoint · Harborpoint is a local business row for Harborpoint in Cairo, Egypt. The amount on this row is 2905.00 EGP. It belongs on the Diary · Harborpoint book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'retail-chain-extra-open'],
            [
                'title' => 'How Harborpoint opens Retail Chain Extra',
                'excerpt' => 'Cairo is where Harborpoint put Retail Chain Extra. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Harborpoint in Cairo runs Retail Chain Extra from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'retail-chain-extra-monday'],
            [
                'title' => 'Retail Chain Extra Monday checklist',
                'category' => 'local business',
                'body' => 'Open Retail Chain Extra, then Money · Harborpoint, then Diary · Harborpoint. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
