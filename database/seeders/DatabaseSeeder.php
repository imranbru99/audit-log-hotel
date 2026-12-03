<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\AuditLogHotelRecord;
use App\Models\AuditLogHotelParty;
use App\Models\AuditLogHotelCash;
use App\Models\AuditLogHotelCrew;
use App\Models\AuditLogHotelSupply;
use App\Models\AuditLogHotelDiary;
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
                'name' => 'Junipermill Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+25100000586',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@audit-log-hotel.test'],
            [
                'name' => 'Amara Mwangi Junipermill',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+251000005861',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@audit-log-hotel.test'],
            [
                'name' => 'Chika Okeke Junipermill',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+251000005862',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Junipermill',
            'legal_name' => 'Junipermill Audit Log Hotel',
            'tagline' => 'Audit Log Hotel in Addis Ababa',
            'brand_color' => '#0e7490',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Ethiopia',
            'city' => 'Addis Ababa',
            'currency' => 'ETB',
            'address' => '686 Bole Road, Addis Ababa, Ethiopia',
            'timezone' => 'Africa/Addis_Ababa',
            'locale' => 'en_ET',
            'company_phone' => '+25100000586',
            'company_email' => 'hello@audit-log-hotel.test',
            'whatsapp' => '25100000586',
            'service_area' => 'Addis Ababa, Ethiopia',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'JUNI-0586',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                AuditLogHotelRecord::query()->updateOrCreate(
            ['folio_no' => 'Audit Log Hotel record 1 · Amara Mwangi Junipermill · Junipermill'],
            [
                'folio_no' => 'Audit Log Hotel record 1 · Amara Mwangi Junipermill · Junipermill',
                'room_code' => 'Addis Ababa Room 1',
                'checked_in' => true,
                'location_name' => 'Amara Mwangi Junipermill',
                'condition_note' => 'Audit Log Hotel record 1 · Amara Mwangi Junipermill · Junipermill is a hospitality row for Junipermill in Addis Ababa, Ethiopia. The amount on this row is 1574.00 ETB. It belongs on the Audit Log Hotel book and is not reused by another application.',
                'sequence_no' => 48
            ]
        );
        AuditLogHotelRecord::query()->updateOrCreate(
            ['folio_no' => 'Audit Log Hotel record 2 · Chika Okeke Junipermill · Junipermill'],
            [
                'folio_no' => 'Audit Log Hotel record 2 · Chika Okeke Junipermill · Junipermill',
                'room_code' => 'Addis Ababa Room 2',
                'checked_in' => false,
                'location_name' => 'Chika Okeke Junipermill',
                'condition_note' => 'Audit Log Hotel record 2 · Chika Okeke Junipermill · Junipermill is a hospitality row for Junipermill in Addis Ababa, Ethiopia. The amount on this row is 1598.00 ETB. It belongs on the Audit Log Hotel book and is not reused by another application.',
                'sequence_no' => 53
            ]
        );
        AuditLogHotelRecord::query()->updateOrCreate(
            ['folio_no' => 'Audit Log Hotel record 3 · Kwame Mwangi Junipermill · Junipermill'],
            [
                'folio_no' => 'Audit Log Hotel record 3 · Kwame Mwangi Junipermill · Junipermill',
                'room_code' => 'Addis Ababa Room 3',
                'checked_in' => true,
                'location_name' => 'Kwame Mwangi Junipermill',
                'condition_note' => 'Audit Log Hotel record 3 · Kwame Mwangi Junipermill · Junipermill is a hospitality row for Junipermill in Addis Ababa, Ethiopia. The amount on this row is 1622.00 ETB. It belongs on the Audit Log Hotel book and is not reused by another application.',
                'sequence_no' => 58
            ]
        );
        AuditLogHotelRecord::query()->updateOrCreate(
            ['folio_no' => 'Audit Log Hotel record 4 · Amina Okeke Junipermill · Junipermill'],
            [
                'folio_no' => 'Audit Log Hotel record 4 · Amina Okeke Junipermill · Junipermill',
                'room_code' => 'Addis Ababa Room 4',
                'checked_in' => false,
                'location_name' => 'Amina Okeke Junipermill',
                'condition_note' => 'Audit Log Hotel record 4 · Amina Okeke Junipermill · Junipermill is a hospitality row for Junipermill in Addis Ababa, Ethiopia. The amount on this row is 1646.00 ETB. It belongs on the Audit Log Hotel book and is not reused by another application.',
                'sequence_no' => 63
            ]
        );
        AuditLogHotelParty::query()->updateOrCreate(
            ['guest_name' => 'Audit Log Hotel party 1 · Jelani Mwangi Junipermill · Junipermill'],
            [
                'guest_name' => 'Audit Log Hotel party 1 · Jelani Mwangi Junipermill · Junipermill',
                'folio_no' => 'Addis Ababa Folio 1',
                'nights' => 48,
                'location_name' => 'Jelani Mwangi Junipermill',
                'handler_name' => 'Jelani Mwangi Junipermill',
                'window_end' => '2026-12-20 08:15:00'
            ]
        );
        AuditLogHotelParty::query()->updateOrCreate(
            ['guest_name' => 'Audit Log Hotel party 2 · Zuri Okeke Junipermill · Junipermill'],
            [
                'guest_name' => 'Audit Log Hotel party 2 · Zuri Okeke Junipermill · Junipermill',
                'folio_no' => 'Addis Ababa Folio 2',
                'nights' => 53,
                'location_name' => 'Zuri Okeke Junipermill',
                'handler_name' => 'Zuri Okeke Junipermill',
                'window_end' => '2026-12-21 09:15:00'
            ]
        );
        AuditLogHotelParty::query()->updateOrCreate(
            ['guest_name' => 'Audit Log Hotel party 3 · Kofi Mwangi Junipermill · Junipermill'],
            [
                'guest_name' => 'Audit Log Hotel party 3 · Kofi Mwangi Junipermill · Junipermill',
                'folio_no' => 'Addis Ababa Folio 3',
                'nights' => 58,
                'location_name' => 'Kofi Mwangi Junipermill',
                'handler_name' => 'Kofi Mwangi Junipermill',
                'window_end' => '2026-12-22 10:15:00'
            ]
        );
        AuditLogHotelParty::query()->updateOrCreate(
            ['guest_name' => 'Audit Log Hotel party 4 · Ayo Okeke Junipermill · Junipermill'],
            [
                'guest_name' => 'Audit Log Hotel party 4 · Ayo Okeke Junipermill · Junipermill',
                'folio_no' => 'Addis Ababa Folio 4',
                'nights' => 63,
                'location_name' => 'Ayo Okeke Junipermill',
                'handler_name' => 'Ayo Okeke Junipermill',
                'window_end' => '2026-12-23 11:15:00'
            ]
        );
        AuditLogHotelCash::query()->updateOrCreate(
            ['money_title' => 'Audit Log Hotel cash 1 · Imani Mwangi Junipermill · Junipermill'],
            [
                'money_title' => 'Audit Log Hotel cash 1 · Imani Mwangi Junipermill · Junipermill',
                'due_on' => '2026-12-20',
                'chase_on' => '2026-12-20',
                'receipt_sent' => true,
                'late_fee' => 1596.00,
                'approved_flag' => true
            ]
        );
        AuditLogHotelCash::query()->updateOrCreate(
            ['money_title' => 'Audit Log Hotel cash 2 · Thabo Okeke Junipermill · Junipermill'],
            [
                'money_title' => 'Audit Log Hotel cash 2 · Thabo Okeke Junipermill · Junipermill',
                'due_on' => '2026-12-21',
                'chase_on' => '2026-12-21',
                'receipt_sent' => false,
                'late_fee' => 1620.00,
                'approved_flag' => false
            ]
        );
        AuditLogHotelCash::query()->updateOrCreate(
            ['money_title' => 'Audit Log Hotel cash 3 · Nia Mwangi Junipermill · Junipermill'],
            [
                'money_title' => 'Audit Log Hotel cash 3 · Nia Mwangi Junipermill · Junipermill',
                'due_on' => '2026-12-22',
                'chase_on' => '2026-12-22',
                'receipt_sent' => true,
                'late_fee' => 1644.00,
                'approved_flag' => true
            ]
        );
        AuditLogHotelCash::query()->updateOrCreate(
            ['money_title' => 'Audit Log Hotel cash 4 · Sefu Okeke Junipermill · Junipermill'],
            [
                'money_title' => 'Audit Log Hotel cash 4 · Sefu Okeke Junipermill · Junipermill',
                'due_on' => '2026-12-23',
                'chase_on' => '2026-12-23',
                'receipt_sent' => false,
                'late_fee' => 1668.00,
                'approved_flag' => false
            ]
        );
        AuditLogHotelCrew::query()->updateOrCreate(
            ['crew_name' => 'Audit Log Hotel crew 1 · Amara Mwangi Junipermill · Junipermill'],
            [
                'crew_name' => 'Audit Log Hotel crew 1 · Amara Mwangi Junipermill · Junipermill',
                'phone_no' => 'Addis Ababa Phone 1',
                'hired_on' => '2026-12-20',
                'crew_note' => 'Audit Log Hotel crew 1 · Amara Mwangi Junipermill · Junipermill is a hospitality row for Junipermill in Addis Ababa, Ethiopia. The amount on this row is 1607.00 ETB. It belongs on the Crew · Addis Ababa book and is not reused by another application.',
                'emergency_name' => 'Amara Mwangi Junipermill',
                'language_name' => 'Amara Mwangi Junipermill'
            ]
        );
        AuditLogHotelCrew::query()->updateOrCreate(
            ['crew_name' => 'Audit Log Hotel crew 2 · Chika Okeke Junipermill · Junipermill'],
            [
                'crew_name' => 'Audit Log Hotel crew 2 · Chika Okeke Junipermill · Junipermill',
                'phone_no' => 'Addis Ababa Phone 2',
                'hired_on' => '2026-12-21',
                'crew_note' => 'Audit Log Hotel crew 2 · Chika Okeke Junipermill · Junipermill is a hospitality row for Junipermill in Addis Ababa, Ethiopia. The amount on this row is 1631.00 ETB. It belongs on the Crew · Addis Ababa book and is not reused by another application.',
                'emergency_name' => 'Chika Okeke Junipermill',
                'language_name' => 'Chika Okeke Junipermill'
            ]
        );
        AuditLogHotelCrew::query()->updateOrCreate(
            ['crew_name' => 'Audit Log Hotel crew 3 · Kwame Mwangi Junipermill · Junipermill'],
            [
                'crew_name' => 'Audit Log Hotel crew 3 · Kwame Mwangi Junipermill · Junipermill',
                'phone_no' => 'Addis Ababa Phone 3',
                'hired_on' => '2026-12-22',
                'crew_note' => 'Audit Log Hotel crew 3 · Kwame Mwangi Junipermill · Junipermill is a hospitality row for Junipermill in Addis Ababa, Ethiopia. The amount on this row is 1655.00 ETB. It belongs on the Crew · Addis Ababa book and is not reused by another application.',
                'emergency_name' => 'Kwame Mwangi Junipermill',
                'language_name' => 'Kwame Mwangi Junipermill'
            ]
        );
        AuditLogHotelCrew::query()->updateOrCreate(
            ['crew_name' => 'Audit Log Hotel crew 4 · Amina Okeke Junipermill · Junipermill'],
            [
                'crew_name' => 'Audit Log Hotel crew 4 · Amina Okeke Junipermill · Junipermill',
                'phone_no' => 'Addis Ababa Phone 4',
                'hired_on' => '2026-12-23',
                'crew_note' => 'Audit Log Hotel crew 4 · Amina Okeke Junipermill · Junipermill is a hospitality row for Junipermill in Addis Ababa, Ethiopia. The amount on this row is 1679.00 ETB. It belongs on the Crew · Addis Ababa book and is not reused by another application.',
                'emergency_name' => 'Amina Okeke Junipermill',
                'language_name' => 'Amina Okeke Junipermill'
            ]
        );
        AuditLogHotelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Audit Log Hotel supply 1 · Jelani Mwangi Junipermill · Junipermill'],
            [
                'supplier_name' => 'Audit Log Hotel supply 1 · Jelani Mwangi Junipermill · Junipermill',
                'last_cost' => 1618.00,
                'preferred' => true,
                'quality_ok' => true,
                'warehouse_name' => 'Jelani Mwangi Junipermill',
                'supply_note' => 'Audit Log Hotel supply 1 · Jelani Mwangi Junipermill · Junipermill is a hospitality row for Junipermill in Addis Ababa, Ethiopia. The amount on this row is 1618.00 ETB. It belongs on the Suppliers · Audit Log Hotel book and is not reused by another application.'
            ]
        );
        AuditLogHotelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Audit Log Hotel supply 2 · Zuri Okeke Junipermill · Junipermill'],
            [
                'supplier_name' => 'Audit Log Hotel supply 2 · Zuri Okeke Junipermill · Junipermill',
                'last_cost' => 1642.00,
                'preferred' => false,
                'quality_ok' => false,
                'warehouse_name' => 'Zuri Okeke Junipermill',
                'supply_note' => 'Audit Log Hotel supply 2 · Zuri Okeke Junipermill · Junipermill is a hospitality row for Junipermill in Addis Ababa, Ethiopia. The amount on this row is 1642.00 ETB. It belongs on the Suppliers · Audit Log Hotel book and is not reused by another application.'
            ]
        );
        AuditLogHotelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Audit Log Hotel supply 3 · Kofi Mwangi Junipermill · Junipermill'],
            [
                'supplier_name' => 'Audit Log Hotel supply 3 · Kofi Mwangi Junipermill · Junipermill',
                'last_cost' => 1666.00,
                'preferred' => true,
                'quality_ok' => true,
                'warehouse_name' => 'Kofi Mwangi Junipermill',
                'supply_note' => 'Audit Log Hotel supply 3 · Kofi Mwangi Junipermill · Junipermill is a hospitality row for Junipermill in Addis Ababa, Ethiopia. The amount on this row is 1666.00 ETB. It belongs on the Suppliers · Audit Log Hotel book and is not reused by another application.'
            ]
        );
        AuditLogHotelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Audit Log Hotel supply 4 · Ayo Okeke Junipermill · Junipermill'],
            [
                'supplier_name' => 'Audit Log Hotel supply 4 · Ayo Okeke Junipermill · Junipermill',
                'last_cost' => 1690.00,
                'preferred' => false,
                'quality_ok' => false,
                'warehouse_name' => 'Ayo Okeke Junipermill',
                'supply_note' => 'Audit Log Hotel supply 4 · Ayo Okeke Junipermill · Junipermill is a hospitality row for Junipermill in Addis Ababa, Ethiopia. The amount on this row is 1690.00 ETB. It belongs on the Suppliers · Audit Log Hotel book and is not reused by another application.'
            ]
        );
        AuditLogHotelDiary::query()->updateOrCreate(
            ['entry_title' => 'Audit Log Hotel diary 1 · Imani Mwangi Junipermill · Junipermill'],
            [
                'entry_title' => 'Audit Log Hotel diary 1 · Imani Mwangi Junipermill · Junipermill',
                'follow_up_on' => '2026-12-20',
                'closed_flag' => true,
                'witness_name' => 'Imani Mwangi Junipermill',
                'attachment_ref' => 'Addis Ababa File reference 1',
                'public_flag' => true
            ]
        );
        AuditLogHotelDiary::query()->updateOrCreate(
            ['entry_title' => 'Audit Log Hotel diary 2 · Thabo Okeke Junipermill · Junipermill'],
            [
                'entry_title' => 'Audit Log Hotel diary 2 · Thabo Okeke Junipermill · Junipermill',
                'follow_up_on' => '2026-12-21',
                'closed_flag' => false,
                'witness_name' => 'Thabo Okeke Junipermill',
                'attachment_ref' => 'Addis Ababa File reference 2',
                'public_flag' => false
            ]
        );
        AuditLogHotelDiary::query()->updateOrCreate(
            ['entry_title' => 'Audit Log Hotel diary 3 · Nia Mwangi Junipermill · Junipermill'],
            [
                'entry_title' => 'Audit Log Hotel diary 3 · Nia Mwangi Junipermill · Junipermill',
                'follow_up_on' => '2026-12-22',
                'closed_flag' => true,
                'witness_name' => 'Nia Mwangi Junipermill',
                'attachment_ref' => 'Addis Ababa File reference 3',
                'public_flag' => true
            ]
        );
        AuditLogHotelDiary::query()->updateOrCreate(
            ['entry_title' => 'Audit Log Hotel diary 4 · Sefu Okeke Junipermill · Junipermill'],
            [
                'entry_title' => 'Audit Log Hotel diary 4 · Sefu Okeke Junipermill · Junipermill',
                'follow_up_on' => '2026-12-23',
                'closed_flag' => false,
                'witness_name' => 'Sefu Okeke Junipermill',
                'attachment_ref' => 'Addis Ababa File reference 4',
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'audit-log-hotel-open'],
            [
                'title' => 'How Junipermill opens Audit Log Hotel',
                'excerpt' => 'In Addis Ababa, Junipermill runs Audit Log Hotel as the daily book of the hotel, from the first quote to the paid invoice.',
                'body' => 'Junipermill in Addis Ababa runs Audit Log Hotel from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'audit-log-hotel-monday'],
            [
                'title' => 'Audit Log Hotel Monday checklist',
                'category' => 'hospitality',
                'body' => 'Open Audit Log Hotel, then Money · Junipermill, then Diary · Junipermill. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
